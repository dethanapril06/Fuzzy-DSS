<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    protected $table = 'criteria';

    protected $fillable = [
        'name',
        'code',
        'type',
        'weight_linguistic_scale_id',
        'weight_lower_bound',
        'weight_middle_point',
        'weight_upper_bound',
        'weight',
    ];

    protected $casts = [
        'weight' => 'decimal:3',
        'weight_lower_bound' => 'decimal:2',
        'weight_middle_point' => 'decimal:2',
        'weight_upper_bound' => 'decimal:2',
    ];

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }

    public function weightLinguisticScale(): BelongsTo
    {
        return $this->belongsTo(LinguisticScale::class, 'weight_linguistic_scale_id');
    }

    public function getWeightTfnAttribute(): array
    {
        return [
            'lower_bound' => (float) ($this->weight_lower_bound ?? $this->weight),
            'middle_point' => (float) ($this->weight_middle_point ?? $this->weight),
            'upper_bound' => (float) ($this->weight_upper_bound ?? $this->weight),
        ];
    }

    public function getWeightTfnTextAttribute(): string
    {
        $tfn = $this->weight_tfn;

        return collect([$tfn['lower_bound'], $tfn['middle_point'], $tfn['upper_bound']])
            ->map(fn ($value) => rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.'))
            ->implode(', ');
    }

    public function getWeightTextAttribute(): string
    {
        return rtrim(rtrim(number_format((float) $this->weight, 2, '.', ''), '0'), '.');
    }
}
