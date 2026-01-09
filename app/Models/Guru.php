<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

protected $fillable = [
    'nama',
    'nomor_induk',
    'nik',
    'jenis_kelamin',
    'tempat_tinggal',
    'tanggal_lahir',
    'alamat',
    'bidang_mengajar', // <--- TAMBAHKAN INI
    'nama_ayah',
    'nama_ibu',
    'nik_ayah',
    'nik_ibu',
    'foto',
];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // Relasi ke Santri
    public function santris()
    {
        return $this->hasMany(Santri::class);
    }
}
