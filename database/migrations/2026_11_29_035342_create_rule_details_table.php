<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_rule', function (Blueprint $table) {
            $table->id('id_detail_rule');
            $table->foreignId('id_rule')->constrained('rule_base', 'id_rule')->cascadeOnDelete();
            $table->foreignId('id_gejala')->constrained('data_gejala', 'id_gejala')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['id_rule', 'id_gejala']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_rule');
    }
};
