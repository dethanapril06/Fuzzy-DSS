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
        Schema::create('linguistic_scales', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique(); // Sangat Rendah, Rendah, Sedang, Tinggi, Sangat Tinggi
            $table->string('code')->unique(); // SR, R, S, T, ST
            $table->decimal('lower_bound', 8, 2); // batas bawah (a)
            $table->decimal('middle_point', 8, 2); // titik tengah (b)
            $table->decimal('upper_bound', 8, 2); // batas atas (c)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('linguistic_scales');
    }
};
