<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nilai_probabilitas', function (Blueprint $table) {
            $table->id('id_probabilitas');
            $table->foreignId('id_gejala')->constrained('data_gejala', 'id_gejala')->cascadeOnDelete();
            $table->foreignId('id_penyakit')->constrained('data_penyakit', 'id_penyakit')->cascadeOnDelete();
            $table->decimal('nilai_probabilitas', 4, 3)->default(0);
            $table->timestamps();

            $table->unique(['id_gejala', 'id_penyakit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nilai_probabilitas');
    }
};
