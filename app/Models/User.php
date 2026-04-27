<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'sekolah',
        'nip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Cek apakah user adalah Guru BK
    public function isGuru(): bool
    {
        return $this->role === 'guru';
    }

    // Cek apakah user adalah Siswa
    public function isSiswa(): bool
    {
        return $this->role === 'siswa';
    }

    public function keluhans()
    {
        return $this->hasMany(\App\Models\Keluhan::class);
    }

    public function jadwalKonselings()
    {
        return $this->hasMany(\App\Models\JadwalKonseling::class);
    }
}