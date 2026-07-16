<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $weights = [
            'C1' => 7,
            'C2' => 6,
            'C3' => 5,
            'C4' => 4,
            'C5' => 3,
            'C6' => 2,
            'C7' => 1,
        ];

        foreach ($weights as $code => $weight) {
            DB::table('criteria')
                ->where('code', $code)
                ->update([
                    'weight_linguistic_scale_id' => null,
                    'weight_lower_bound' => null,
                    'weight_middle_point' => null,
                    'weight_upper_bound' => null,
                    'weight' => $weight,
                ]);
        }
    }

    public function down(): void
    {
        // The previous fuzzy linguistic weights cannot be restored reliably.
    }
};
