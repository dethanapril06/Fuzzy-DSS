<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LinguisticScale extends Model
{
    protected $fillable = [
        'name',
        'code',
        'lower_bound',
        'middle_point',
        'upper_bound',
    ];

    protected $casts = [
        'lower_bound' => 'decimal:2',
        'middle_point' => 'decimal:2',
        'upper_bound' => 'decimal:2',
    ];

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }
}
