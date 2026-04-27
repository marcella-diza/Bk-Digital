<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JadwalKonseling extends Model
{
    protected $fillable = [
        'siswa_id', 'user_id', 'topik', 'tanggal', 'waktu',
        'ruangan', 'status', 'catatan',
    ];

    protected $casts = ['tanggal' => 'date'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Terjadwal'   => 'badge-purple',
            'Berlangsung' => 'badge-amber',
            'Selesai'     => 'badge-green',
            'Dibatalkan'  => 'badge-red',
            default       => 'badge-gray',
        };
    }
}