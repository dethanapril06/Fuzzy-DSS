<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('criteria', 'weight_linguistic_scale_id')) {
            return;
        }

        Schema::table('criteria', function (Blueprint $table) {
            $table->foreignId('weight_linguistic_scale_id')
                ->nullable()
                ->after('type')
                ->constrained('linguistic_scales')
                ->nullOnDelete();
            $table->decimal('weight_lower_bound', 8, 2)->nullable()->after('weight_linguistic_scale_id');
            $table->decimal('weight_middle_point', 8, 2)->nullable()->after('weight_lower_bound');
            $table->decimal('weight_upper_bound', 8, 2)->nullable()->after('weight_middle_point');
        });

        DB::table('criteria')->orderBy('id')->chunk(100, function ($criteria) {
            foreach ($criteria as $criterion) {
                DB::table('criteria')
                    ->where('id', $criterion->id)
                    ->update([
                        'weight_lower_bound' => $criterion->weight,
                        'weight_middle_point' => $criterion->weight,
                        'weight_upper_bound' => $criterion->weight,
                    ]);
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('criteria', 'weight_linguistic_scale_id')) {
            return;
        }

        Schema::table('criteria', function (Blueprint $table) {
            $table->dropConstrainedForeignId('weight_linguistic_scale_id');
            $table->dropColumn([
                'weight_lower_bound',
                'weight_middle_point',
                'weight_upper_bound',
            ]);
        });
    }
};
