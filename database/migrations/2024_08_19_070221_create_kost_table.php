<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kosts', function (Blueprint $table) {
            $table->id(); // sudah primary key & auto increment
            $table->string('nama_kos', 100);
            $table->string('slug', 100);
            $table->string('pemilik', 100);
            $table->string('telp_pemilik', 50);
            $table->text('lokasi'); // tanpa panjang
            $table->integer('panjang');
            $table->integer('lebar');
            $table->integer('kamar_kosong');
            $table->float('harga_min');
            $table->float('harga_max');
            $table->string('batasan_agama', 200);
            $table->string('s_ac', 30)->default('Tidak tersedia');
            $table->string('s_kipasangin', 30)->default('Tidak tersedia');
            $table->string('s_ventilasi', 30)->default('Tidak tersedia');
            $table->text('deskripsi')->nullable();
            $table->string('s_wifi', 20)->default('Tidak tersedia');
            $table->string('s_kamar_mandi', 50);
            $table->string('pinpoint', 200)->default("Tidak tahu")->nullable();
            $table->string('batasan_mahasiswa', 50);
            $table->string('tipe_kos', 50);
            $table->string('tipe_bayar', 50);
            $table->integer('watt_listrik')->nullable();
            $table->string('s_listrik', 50)->default('Tidak tersedia');
            $table->string('s_mejabelajar', 20)->default('Tidak tersedia');
            $table->string('s_kasur', 20)->default('Tidak tersedia');
            $table->string('s_parkir', 20)->default('Tidak tersedia');
            $table->string('s_lemari', 20)->default('Tidak tersedia');
            $table->string('s_kulkas', 20)->default('Tidak tersedia');
            $table->string('s_jemuran', 20)->default('Tidak tersedia');
            $table->string('s_rooftop', 20)->default('Tidak tersedia');
            $table->string('s_mesincuci', 20)->default('Tidak tersedia');
            $table->string('foto', 200)->nullable();
            $table->string('s_dapur', 50)->default('Tidak tersedia');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kosts');
    }
};
