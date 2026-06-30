<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->comment('Nama kriteria, e.g. Harga, RAM');
            $table->string('code', 20)->unique()->comment('Kode unik, e.g. C1, C2');
            $table->enum('type', ['benefit', 'cost'])->default('benefit')
                  ->comment('benefit = nilai tinggi lebih baik, cost = nilai rendah lebih baik');
            $table->text('description')->nullable();
            $table->decimal('weight', 5, 4)->default(0)->comment('Bobot langsung 0-1, total harus = 1');
            $table->unsignedTinyInteger('weight_order')->default(0)->comment('Urutan tampil kriteria');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('is_active');
            $table->index('code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
