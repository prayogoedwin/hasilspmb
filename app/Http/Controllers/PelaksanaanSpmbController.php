<?php

namespace App\Http\Controllers;

use App\Models\PelaksanaanSpmb;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PelaksanaanSpmbController extends Controller
{
    public function index(): View
    {
        $items = PelaksanaanSpmb::query()
            ->withCount('details')
            ->orderByDesc('tahun_data')
            ->orderBy('judul_spmb')
            ->paginate(10);

        return view('pelaksanaan-spmb.index', compact('items'));
    }

    public function create(): View
    {
        return view('pelaksanaan-spmb.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $userId = auth()->id();
        $created = null;

        DB::transaction(function () use ($validated, $userId, &$created) {
            $created = PelaksanaanSpmb::create([
                'judul_spmb' => $validated['judul_spmb'],
                'slug' => $this->generateUniqueSlug($validated['judul_spmb'], (int) $validated['tahun_data']),
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'tahun_data' => $validated['tahun_data'],
                'keterangan' => $validated['keterangan'] ?? null,
                'is_published' => $validated['is_published'] ?? false,
                'published_at' => ($validated['is_published'] ?? false) ? now() : null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        });

        return to_route('pelaksanaan-spmb.edit', $created)->with('status', 'Data SPMB berhasil dibuat. Silakan tambah detail rekap.');
    }

    public function show(PelaksanaanSpmb $pelaksanaanSpmb): View
    {
        $pelaksanaanSpmb->load(['details' => function ($query) {
            $query->orderBy('urutan')->orderBy('id');
        }]);

        return view('pelaksanaan-spmb.show', compact('pelaksanaanSpmb'));
    }

    public function apiPreview(Request $request, PelaksanaanSpmb $pelaksanaanSpmb): View
    {
        $jenisDataList = $pelaksanaanSpmb->details()
            ->select('jenis_data')
            ->distinct()
            ->orderBy('jenis_data')
            ->pluck('jenis_data');

        $selectedJenisData = $request->query('jenis_data');
        if (empty($selectedJenisData) && $jenisDataList->isNotEmpty()) {
            $selectedJenisData = $jenisDataList->first();
        }

        $payload = $this->buildApiPayload(
            (int) $pelaksanaanSpmb->tahun_data,
            $selectedJenisData,
            false
        );

        $apiUrl = url('/api/spmb').'?'.http_build_query([
            'tahun' => $pelaksanaanSpmb->tahun_data,
            'jenis_data' => $selectedJenisData,
            'published_only' => 0,
        ]);

        return view('pelaksanaan-spmb.api-preview', [
            'pelaksanaanSpmb' => $pelaksanaanSpmb,
            'jenisDataList' => $jenisDataList,
            'selectedJenisData' => $selectedJenisData,
            'apiUrl' => $apiUrl,
            'jsonResponse' => json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
        ]);
    }

    public function edit(PelaksanaanSpmb $pelaksanaanSpmb): View
    {
        $pelaksanaanSpmb->load(['details' => function ($query) {
            $query->orderBy('urutan')->orderBy('id');
        }]);

        return view('pelaksanaan-spmb.edit', compact('pelaksanaanSpmb'));
    }

    public function update(Request $request, PelaksanaanSpmb $pelaksanaanSpmb): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $userId = auth()->id();

        DB::transaction(function () use ($validated, $pelaksanaanSpmb, $userId) {
            $slugBaseChanged = $pelaksanaanSpmb->judul_spmb !== $validated['judul_spmb']
                || (int) $pelaksanaanSpmb->tahun_data !== (int) $validated['tahun_data'];

            $pelaksanaanSpmb->update([
                'judul_spmb' => $validated['judul_spmb'],
                'slug' => $slugBaseChanged
                    ? $this->generateUniqueSlug($validated['judul_spmb'], (int) $validated['tahun_data'], $pelaksanaanSpmb->id)
                    : $pelaksanaanSpmb->slug,
                'tahun_ajaran' => $validated['tahun_ajaran'],
                'tahun_data' => $validated['tahun_data'],
                'keterangan' => $validated['keterangan'] ?? null,
                'is_published' => $validated['is_published'] ?? false,
                'published_at' => ($validated['is_published'] ?? false)
                    ? ($pelaksanaanSpmb->published_at ?? now())
                    : null,
                'updated_by' => $userId,
            ]);

            $pelaksanaanSpmb->details()->update(['deleted_by' => $userId]);
            $pelaksanaanSpmb->details()->delete();
            $this->syncDetails($pelaksanaanSpmb, $validated['details'] ?? [], $userId);
        });

        return to_route('pelaksanaan-spmb.index')->with('status', 'Pelaksanaan SPMB berhasil diperbarui.');
    }

    public function destroy(PelaksanaanSpmb $pelaksanaanSpmb): RedirectResponse
    {
        $userId = auth()->id();
        $pelaksanaanSpmb->details()->update(['deleted_by' => $userId]);
        $pelaksanaanSpmb->details()->delete();
        $pelaksanaanSpmb->update(['deleted_by' => $userId]);
        $pelaksanaanSpmb->delete();

        return to_route('pelaksanaan-spmb.index')->with('status', 'Pelaksanaan SPMB berhasil dihapus.');
    }

    private function validateRequest(Request $request): array
    {
        return $request->validate([
            'judul_spmb' => ['required', 'string', 'max:255'],
            'tahun_ajaran' => ['required', 'string', 'max:20'],
            'tahun_data' => ['required', 'integer', 'min:2000', 'max:2100'],
            'keterangan' => ['nullable', 'string'],
            'is_published' => ['nullable', 'boolean'],
            'details' => ['nullable', 'array'],
            'details.*.jenis_data' => ['required_with:details', 'string', 'max:150'],
            'details.*.judul_detail' => ['required_with:details', 'string', 'max:255'],
            'details.*.item_key' => ['nullable', 'string', 'max:150'],
            'details.*.parent_key' => ['nullable', 'string', 'max:150'],
            'details.*.group_key' => ['nullable', 'string', 'max:150'],
            'details.*.tipe_nilai' => ['required_with:details', 'in:angka,persen,teks,json'],
            'details.*.nilai_angka' => ['nullable', 'numeric'],
            'details.*.nilai_teks' => ['nullable', 'string'],
            'details.*.nilai_json' => ['nullable', 'json'],
            'details.*.urutan' => ['nullable', 'integer', 'min:0'],
            'details.*.metadata' => ['nullable', 'json'],
        ]);
    }

    private function syncDetails(PelaksanaanSpmb $pelaksanaanSpmb, array $details, ?int $userId): void
    {
        foreach ($details as $index => $detail) {
            $isEmpty = empty($detail['jenis_data']) && empty($detail['judul_detail'])
                && empty($detail['nilai_angka']) && empty($detail['nilai_teks']) && empty($detail['nilai_json']);

            if ($isEmpty) {
                continue;
            }

            $pelaksanaanSpmb->details()->create([
                'jenis_data' => $detail['jenis_data'],
                'judul_detail' => $detail['judul_detail'],
                'item_key' => $detail['item_key'] ?? null,
                'parent_key' => $detail['parent_key'] ?? null,
                'group_key' => $detail['group_key'] ?? null,
                'tipe_nilai' => $detail['tipe_nilai'] ?? 'angka',
                'nilai_angka' => $detail['nilai_angka'] ?? null,
                'nilai_teks' => $detail['nilai_teks'] ?? null,
                'nilai_json' => ! empty($detail['nilai_json']) ? json_decode($detail['nilai_json'], true) : null,
                'urutan' => $detail['urutan'] ?? $index,
                'metadata' => ! empty($detail['metadata']) ? json_decode($detail['metadata'], true) : null,
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);
        }
    }

    private function generateUniqueSlug(string $judulSpmb, int $tahunData, ?int $ignoreId = null): string
    {
        $base = Str::slug($judulSpmb.'-'.$tahunData);
        $slug = $base;
        $counter = 1;

        while (
            PelaksanaanSpmb::query()
                ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
                ->where('slug', $slug)
                ->exists()
        ) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function buildApiPayload(int $tahun, ?string $jenisData, bool $publishedOnly = true): array
    {
        $query = PelaksanaanSpmb::query()
            ->where('tahun_data', $tahun)
            ->with(['details' => function ($detailQuery) use ($jenisData) {
                $detailQuery->orderBy('urutan')->orderBy('id');

                if (! empty($jenisData)) {
                    $detailQuery->where('jenis_data', $jenisData);
                }
            }]);

        if ($publishedOnly) {
            $query->where('is_published', true);
        }

        $records = $query->orderBy('judul_spmb')->get();

        return [
            'meta' => [
                'tahun' => $tahun,
                'jenis_data' => $jenisData,
                'published_only' => $publishedOnly,
                'total_pelaksanaan' => $records->count(),
                'total_detail' => $records->sum(fn ($record) => $record->details->count()),
            ],
            'data' => $records->map(function (PelaksanaanSpmb $pelaksanaan) {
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
            })->values()->toArray(),
        ];
    }
}
