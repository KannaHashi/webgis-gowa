<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tutupan_lahan', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->string('nama_layer');
            $table->text('deskripsi')->nullable();
            $table->string('file_citra')->nullable(); // path to JPG/PNG image
            $table->string('file_geojson')->nullable(); // path to GeoJSON file
            $table->timestamps();

            // Add index for better performance
            $table->index('tahun');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tutupan_lahan');
    }
};
