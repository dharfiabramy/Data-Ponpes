<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('biografis', function (Blueprint $table) {
        $table->id();
        $table->string('judul'); // Contoh: Sejarah Berdiri, Profil Abu Pimpinan
        $table->string('kategori'); // Sejarah, Pimpinan, VisiMisi, Pendidikan
        $table->text('isi'); // Cerita lengkapnya
        $table->string('foto')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('biografis');
    }
};
