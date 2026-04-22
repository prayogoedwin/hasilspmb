<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class PelaksanaanSpmb extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'pelaksanaan_spmb';

    protected $fillable = [
        'judul_spmb',
        'slug',
        'tahun_ajaran',
        'tahun_data',
        'keterangan',
        'is_published',
        'published_at',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected function casts(): array
    {
        return [
            'tahun_data' => 'integer',
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPelaksanaanSpmb::class, 'pelaksanaan_spmb_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
