<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('solusi', function (Blueprint $table) {
            $table->id('id_solusi');
            $table->string('kode_solusi', 10)->unique();
            $table->foreignId('id_penyakit')->constrained('data_penyakit', 'id_penyakit')->cascadeOnDelete();
            $table->text('deskripsi_solusi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solusi');
    }
};
