<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SawResult extends Model
{
    protected $fillable = [
        'smartphone_id',
        'final_score',
        'rank',
        'normalized_scores',
        'weighted_scores',
        'calculated_by',
        'calculated_at',
    ];

    protected $casts = [
        'final_score'       => 'float',
        'rank'              => 'integer',
        'normalized_scores' => 'array',
        'weighted_scores'   => 'array',
        'calculated_at'     => 'datetime',
    ];

    public function smartphone(): BelongsTo
    {
        return $this->belongsTo(Smartphone::class);
    }

    public function calculator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'calculated_by');
    }

    public function scopeRanked($query)
    {
        return $query->orderBy('rank');
    }
}
