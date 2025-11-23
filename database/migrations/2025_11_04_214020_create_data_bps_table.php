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
        Schema::create('data_bps', function (Blueprint $table) {
            $table->id();
            $table->integer('tahun');
            $table->bigInteger('jumlah_penduduk');
            $table->decimal('luas_wilayah', 10, 2); // in km²
            $table->decimal('laju_pertumbuhan', 5, 2)->nullable(); // percentage
            $table->timestamps();

            // Add index for better performance
            $table->index('tahun');
            $table->unique('tahun'); // Only one record per year
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_bps');
    }
};
