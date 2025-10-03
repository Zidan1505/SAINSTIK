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
        Schema::create('places', function (Blueprint $table) {
            $table->id();
            $table->string('name');              // Nama tempat, contoh: Warteg, Indomaret
            $table->text('address');             // Alamat lengkap
            $table->decimal('latitude', 15, 8);   // Koordinat Latitude
            $table->decimal('longitude', 15, 8);  // Koordinat Longitude
            $table->string('image')->nullable(); // Foto opsional
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('places');
    }
};
