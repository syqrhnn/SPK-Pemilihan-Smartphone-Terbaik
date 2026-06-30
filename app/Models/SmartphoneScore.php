<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SmartphoneScore extends Model
{
    protected $fillable = [
        'smartphone_id',
        'criteria_id',
        'score',
        'scored_by',
    ];

    protected $casts = [
        'score' => 'float',
    ];

    public function smartphone(): BelongsTo
    {
        return $this->belongsTo(Smartphone::class);
    }

    public function criteria(): BelongsTo
    {
        return $this->belongsTo(Criteria::class);
    }

    public function scorer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'scored_by');
    }
}
