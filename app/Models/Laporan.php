<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporans';
    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_user',
        'jenis_laporan',
        'nama_barang',
        'kategori',
        'deskripsi',
        'tanggal_kejadian',
        'foto',
        'kontak',
        'status',
        'tanggal_upload',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
            'tanggal_upload' => 'datetime',
        ];
    }

    /**
     * Get the user that owns the laporan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}
