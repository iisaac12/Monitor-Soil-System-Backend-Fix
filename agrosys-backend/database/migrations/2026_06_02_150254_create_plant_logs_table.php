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
    Schema::create('plant_logs', function (Blueprint $table) {
        $table->id();
        $table->string('plant_name'); // Nama tanaman hasil tebakan AI
        $table->text('analysis_result'); // Hasil analisis dari Gemini
        $table->timestamps(); // Menyimpan created_at otomatis (hari/bulan/tahun)
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plant_logs');
    }
};
