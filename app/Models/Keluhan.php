<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Keluhan extends Model
{
    /**
     * Beritahu Laravel untuk menggunakan tabel 'pengaduans' 
     * karena secara default Laravel mencari tabel 'keluhans'
     */
    protected $table = 'keluhans';

    /**
     * Kolom yang boleh diisi (Mass Assignment)
     */
protected $fillable = [
    'user_id', 'title', 'category', 'incident_date',
    'description', 'evidence', 'is_anonymous', 'status',
];

    /**
     * Relasi ke model Siswa
     */
    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class);
    }

    /**
     * Relasi ke model User (Guru/Admin)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Accessor untuk warna Badge Status
     * Digunakan di view: $keluhan->status_badge_class
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Baru'    => 'badge-cyan',
            'Proses'  => 'badge-amber',
            'Selesai' => 'badge-green',
            default   => 'badge-gray',
        };
    }

    /**
     * Accessor untuk warna Badge Urgensi
     * Digunakan di view: $keluhan->urgensi_class
     */
    public function getUrgensiClassAttribute(): string
    {
        return match ($this->urgensi) {
            'Darurat' => 'badge-red',
            'Tinggi'  => 'badge-amber',
            'Sedang'  => 'badge-cyan',
            default   => 'badge-gray',
        };
    }
}