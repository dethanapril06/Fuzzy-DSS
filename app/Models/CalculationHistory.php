<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalculationHistory extends Model
{
    protected $fillable = [
        'result_id',
        'step_number',
        'step_name',
        'description',
        'calculation_data',
    ];

    protected $casts = [
        'calculation_data' => 'json',
    ];

    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }
}
