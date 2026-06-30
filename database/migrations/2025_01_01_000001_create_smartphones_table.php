<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('smartphones', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Nama smartphone, e.g. Samsung Galaxy A55');
            $table->string('brand', 50)->comment('Merek smartphone');
            $table->string('image')->nullable()->comment('Path to smartphone image');
            $table->text('description')->nullable();
            $table->string('release_year', 10)->nullable()->comment('Tahun rilis');
            $table->string('shopee_url', 500)->nullable()->comment('Link beli di Shopee');
            $table->string('tokopedia_url', 500)->nullable()->comment('Link beli di Tokopedia');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('created_by')
                  ->references('id')
                  ->on('users')
                  ->nullOnDelete();

            $table->index('status');
            $table->index('brand');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('smartphones');
    }
};
