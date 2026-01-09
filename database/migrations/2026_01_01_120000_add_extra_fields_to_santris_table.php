<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddExtraFieldsToSantrisTable extends Migration
{
    public function up()
    {
        Schema::table('santris', function (Blueprint $table) {
            if (!Schema::hasColumn('santris', 'tempat_lahir')) {
                $table->string('tempat_lahir')->nullable()->after('alamat');
            }
            if (!Schema::hasColumn('santris', 'nomor_telepon_ayah')) {
                $table->string('nomor_telepon_ayah')->nullable()->after('nama_ayah');
            }
            if (!Schema::hasColumn('santris', 'nomor_telepon_ibu')) {
                $table->string('nomor_telepon_ibu')->nullable()->after('nama_ibu');
            }
            if (!Schema::hasColumn('santris', 'alamat_orang_tua')) {
                $table->text('alamat_orang_tua')->nullable()->after('nomor_telepon_ibu');
            }
            if (!Schema::hasColumn('santris', 'status')) {
                $table->string('status')->nullable()->after('alamat_orang_tua');
            }
        });
    }

    public function down()
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['tempat_lahir','nomor_telepon_ayah','nomor_telepon_ibu','alamat_orang_tua','status']);
        });
    }
}
