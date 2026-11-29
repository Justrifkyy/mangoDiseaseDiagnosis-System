<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rule_base', function (Blueprint $table) {
            $table->id('id_rule');
            $table->string('kode_rule', 10)->unique();
            $table->foreignId('id_penyakit')->constrained('data_penyakit', 'id_penyakit')->cascadeOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rule_base');
    }
};
