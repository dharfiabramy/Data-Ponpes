<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Hapus tabel lama jika ada biar bersih
        Schema::dropIfExists('santris');

        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_induk')->unique()->nullable(); // Pengganti NIS
            $table->string('nik')->unique()->nullable();
            $table->string('nama'); // Pengganti nama_lengkap
            $table->string('jenis_kelamin');
            $table->string('tempat_tinggal')->nullable(); // Kita anggap ini Tempat Lahir
            $table->date('tanggal_lahir');
            $table->string('alamat');
            
            // Data Orang Tua
            $table->string('nama_ayah')->nullable();
            $table->string('nik_ayah')->nullable();
            $table->string('nama_ibu')->nullable();
            $table->string('nik_ibu')->nullable();
            
            // Tambahan Wajib untuk UI
            $table->string('foto')->nullable(); 
            $table->unsignedBigInteger('guru_id')->nullable(); // Hapus constrained dulu biar aman jika tabel guru belum ada
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('santris');
    }
};