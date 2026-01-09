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
    Schema::create('galeris', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->enum('kategori', ['Beut Kitab', 'Ibadah', 'Meuseuraya', 'PHBI', 'Fasilitas', 'Lainnya']);
        $table->text('deskripsi')->nullable();
        $table->date('tanggal_kegiatan')->nullable();
        $table->string('foto');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
