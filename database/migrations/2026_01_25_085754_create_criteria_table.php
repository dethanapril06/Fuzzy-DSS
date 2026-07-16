<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('criteria', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Nama kriteria
            $table->string('code')->unique(); // Kode kriteria
            $table->enum('type', ['benefit', 'cost'])->default('benefit'); // Benefit atau Cost
            $table->foreignId('weight_linguistic_scale_id')->nullable()->constrained('linguistic_scales')->nullOnDelete();
            $table->decimal('weight_lower_bound', 8, 2)->nullable();
            $table->decimal('weight_middle_point', 8, 2)->nullable();
            $table->decimal('weight_upper_bound', 8, 2)->nullable();
            $table->decimal('weight', 8, 3); // Nilai bobot kriteria sebelum normalisasi
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('criteria');
    }
};
