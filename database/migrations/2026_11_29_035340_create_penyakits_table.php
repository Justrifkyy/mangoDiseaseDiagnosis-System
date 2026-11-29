<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_penyakit', function (Blueprint $table) {
            $table->id('id_penyakit');
            $table->string('kode_penyakit', 10)->unique();
            $table->string('nama_penyakit', 100);
            $table->text('penyebab');
            $table->text('deskripsi')->nullable();
            $table->decimal('nilai_prior', 5, 4)->default(0.3333);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_penyakit');
    }
};
