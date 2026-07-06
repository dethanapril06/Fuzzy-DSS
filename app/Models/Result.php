<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Result extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'description',
        'assessment_criteria',
        'calculated_at',
    ];

    protected $casts = [
        'assessment_criteria' => 'json',
        'calculated_at' => 'datetime',
    ];

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function details(): HasMany
    {
        return $this->hasMany(ResultDetail::class);
    }

    public function calculations(): HasMany
    {
        return $this->hasMany(CalculationHistory::class);
    }
}
