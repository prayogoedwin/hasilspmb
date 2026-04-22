<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PelaksanaanSpmb;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SpmbController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $publishedOnly = $this->parseBoolean($request->query('published_only'), true);

        $validated = $request->validate([
            'tahun' => ['required', 'integer', 'min:2000', 'max:2100'],
            'jenis_data' => ['nullable', 'string', 'max:150'],
        ]);

        $query = PelaksanaanSpmb::query()
            ->where('tahun_data', $validated['tahun'])
            ->with(['details' => function ($detailQuery) use ($validated) {
                $detailQuery->orderBy('urutan')->orderBy('id');

                if (! empty($validated['jenis_data'])) {
                    $detailQuery->where('jenis_data', $validated['jenis_data']);
                }
            }]);

        if ($publishedOnly === true) {
            $query->where('is_published', true);
        }

        $records = $query->orderBy('judul_spmb')->get();

        $data = $records->map(fn (PelaksanaanSpmb $pelaksanaan) => $this->serializePelaksanaan($pelaksanaan))->values();

        return response()->json([
            'status' => 1,
            'message' => 'Data SPMB berhasil diambil.',
            'meta' => [
                'tahun' => (int) $validated['tahun'],
                'jenis_data' => $validated['jenis_data'] ?? null,
                'published_only' => $publishedOnly,
                'total_pelaksanaan' => $records->count(),
                'total_detail' => $records->sum(fn ($record) => $record->details->count()),
            ],
            'data' => $data,
        ]);
    }

    public function byJudul(Request $request): JsonResponse
    {
        $publishedOnly = $this->parseBoolean($request->query('published_only'), false);

        $validated = $request->validate([
            'judul_spmb' => ['required', 'string', 'max:255'],
        ]);

        $record = PelaksanaanSpmb::query()
            ->where('judul_spmb', $validated['judul_spmb'])
            ->when($publishedOnly === true, fn ($query) => $query->where('is_published', true))
            ->with(['details' => function ($detailQuery) {
                $detailQuery->orderBy('urutan')->orderBy('id');
            }])
            ->first();

        if (! $record) {
            return response()->json([
                'status' => 0,
                'message' => 'Data SPMB tidak ditemukan.',
                'meta' => [
                    'judul_spmb' => $validated['judul_spmb'],
                    'published_only' => $publishedOnly,
                ],
                'data' => null,
            ], 404);
        }

        return response()->json([
            'status' => 1,
            'message' => 'Data SPMB berhasil diambil.',
            'meta' => [
                'judul_spmb' => $validated['judul_spmb'],
                'published_only' => $publishedOnly,
                'total_detail' => $record->details->count(),
            ],
            'data' => $this->serializePelaksanaan($record),
        ]);
    }

    private function parseBoolean(mixed $value, bool $default): bool
    {
        if ($value === null || $value === '') {
            return $default;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE) ?? $default;
    }

    private function serializePelaksanaan(PelaksanaanSpmb $pelaksanaan): array
    {
        return [
            'id' => $pelaksanaan->id,
            'judul_spmb' => $pelaksanaan->judul_spmb,
            'slug' => $pelaksanaan->slug,
            'tahun_ajaran' => $pelaksanaan->tahun_ajaran,
            'tahun_data' => $pelaksanaan->tahun_data,
            'keterangan' => $pelaksanaan->keterangan,
            'is_published' => $pelaksanaan->is_published,
            'published_at' => $pelaksanaan->published_at,
            'details' => $pelaksanaan->details->map(function ($detail) {
                return [
                    'id' => $detail->id,
                    'jenis_data' => $detail->jenis_data,
                    'judul_detail' => $detail->judul_detail,
                    'item_key' => $detail->item_key,
                    'parent_key' => $detail->parent_key,
                    'group_key' => $detail->group_key,
                    'tipe_nilai' => $detail->tipe_nilai,
                    'nilai_angka' => $detail->nilai_angka,
                    'nilai_teks' => $detail->nilai_teks,
                    'nilai_json' => $detail->nilai_json,
                    'urutan' => $detail->urutan,
                    'metadata' => $detail->metadata,
                ];
            })->values(),
        ];
    }
}
