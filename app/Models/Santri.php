<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_induk',
        'nik',
        'nama',
        'jenis_kelamin',
        'tempat_tinggal',
        'tanggal_lahir',
        'alamat',
        'nama_ayah',
        'nik_ayah',
        'nama_ibu',
        'nik_ibu',
        'guru_id',
        'foto'
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];
}  