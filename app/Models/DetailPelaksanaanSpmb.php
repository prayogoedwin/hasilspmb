<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class DetailPelaksanaanSpmb extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'detail_pelaksanaan_spmb';

    protected $fillable = [
        'pelaksanaan_spmb_id',
        'jenis_data',
        'judul_detail',
        'item_key',
        'parent_key',
        'group_key',
        'tipe_nilai',
        'nilai_angka',
        'nilai_teks',
        'nilai_json',
        'urutan',
        'metadata',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected function casts(): array
    {
        return [
            'nilai_angka' => 'decimal:4',
            'nilai_json' => 'array',
            'metadata' => 'array',
            'urutan' => 'integer',
        ];
    }

    public function pelaksanaan(): BelongsTo
    {
        return $this->belongsTo(PelaksanaanSpmb::class, 'pelaksanaan_spmb_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
