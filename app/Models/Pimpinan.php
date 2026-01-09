<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pimpinan extends Model
{
    use HasFactory;

    protected $table = 'pimpinans';

    // PENTING: Daftarkan semua nama kolom database di sini agar bisa disimpan
    protected $fillable = [
        'nik',
        'nama_lengkap',
        'gelar_depan',
        'gelar_belakang',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'no_hp',
        'jabatan',
        'pendidikan_terakhir',
        'alamat_lengkap',
        'foto'
    ];
}