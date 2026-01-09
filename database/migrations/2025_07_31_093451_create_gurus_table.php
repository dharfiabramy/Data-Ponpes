<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGurusTable extends Migration
{
public function up()
{
    Schema::create('gurus', function (Blueprint $table) {
        $table->id();
        $table->string('nomor_induk')->unique()->nullable();
        $table->string('nik')->unique()->nullable();
        $table->string('nama');
        $table->string('jenis_kelamin');
        $table->string('tempat_tinggal')->nullable();
        $table->date('tanggal_lahir');
        $table->text('alamat');
        
        // KOLOM BARU KHUSUS KITAB
        $table->string('bidang_mengajar')->nullable(); 

        $table->string('nama_ayah')->nullable();
        $table->string('nama_ibu')->nullable();
        $table->string('nik_ayah')->nullable();
        $table->string('nik_ibu')->nullable();
        
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}
public function down()
{
    Schema::dropIfExists('gurus');
}
}