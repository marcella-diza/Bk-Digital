<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Siswa extends Model
{
    protected $fillable = [
        'nama', 'nis', 'kelas', 'jurusan', 'gender',
        'tanggal_lahir', 'no_hp_ortu', 'nama_wali', 'alamat',
    ];

    protected $casts = ['tanggal_lahir' => 'date'];

    public function keluhans()
    {
        return $this->hasMany(Keluhan::class);
    }

    public function jadwalKonselings()
    {
        return $this->hasMany(JadwalKonseling::class);
    }
}