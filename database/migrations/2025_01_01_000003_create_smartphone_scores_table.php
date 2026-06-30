<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smartphone_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('smartphone_id');
            $table->unsignedBigInteger('criteria_id');
            $table->decimal('score', 15, 4)->default(0)
                  ->comment('Nilai aktual: harga (rupiah), RAM (GB), baterai (mAh), kamera (MP)');
            $table->unsignedBigInteger('scored_by')->nullable();
            $table->timestamps();

            $table->unique(['smartphone_id', 'criteria_id']);

            $table->foreign('smartphone_id')->references('id')->on('smartphones')->cascadeOnDelete();
            $table->foreign('criteria_id')->references('id')->on('criteria')->cascadeOnDelete();
            $table->foreign('scored_by')->references('id')->on('users')->nullOnDelete();

            $table->index('smartphone_id');
            $table->index('criteria_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartphone_scores');
    }
};
