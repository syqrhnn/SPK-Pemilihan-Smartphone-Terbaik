<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('saw_results', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('smartphone_id');
            $table->decimal('final_score', 10, 8)->default(0)->comment('Nilai preferensi Vi SAW');
            $table->unsignedInteger('rank')->default(0);
            $table->json('normalized_scores')->nullable()->comment('[criteria_id => rij]');
            $table->json('weighted_scores')->nullable()->comment('[criteria_id => vij]');
            $table->unsignedBigInteger('calculated_by')->nullable();
            $table->timestamp('calculated_at')->nullable();
            $table->timestamps();

            $table->unique('smartphone_id');

            $table->foreign('smartphone_id')->references('id')->on('smartphones')->cascadeOnDelete();
            $table->foreign('calculated_by')->references('id')->on('users')->nullOnDelete();

            $table->index('rank');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saw_results');
    }
};
