<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultDetail extends Model
{
    protected $fillable = [
        'result_id',
        'alternative_id',
        'score',
        'ranking',
        'details',
    ];

    protected $casts = [
        'details' => 'json',
        'score' => 'decimal:6',
    ];

    public function result(): BelongsTo
    {
        return $this->belongsTo(Result::class);
    }

    public function alternative(): BelongsTo
    {
        return $this->belongsTo(Alternative::class);
    }
}
