<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Criteria extends Model
{
    use HasFactory;

    protected $table = 'criteria';

    protected $fillable = [
        'name',
        'code',
        'type',
        'description',
        'weight',
        'weight_order',
        'is_active',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'weight'       => 'float',
        'weight_order' => 'integer',
        'type'         => 'string',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */

    public function smartphoneScores(): HasMany
    {
        return $this->hasMany(SmartphoneScore::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('weight_order');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */

    public function getIsBenefitAttribute(): bool
    {
        return $this->type === 'benefit';
    }

    public function getWeightPercentAttribute(): string
    {
        return number_format($this->weight * 100, 0) . '%';
    }
}
