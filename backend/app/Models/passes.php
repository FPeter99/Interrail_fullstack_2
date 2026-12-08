<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class passes extends Model
{
    use HasFactory;

    protected $table = 'passes';

    protected $fillable = [
        'territory_id',
        'pass_duration_id',
        'age_category_id',
        'travel_class',
        'price_eur',
    ];

    protected function casts(): array
    {
        return [
            'territory_id' => 'integer',
            'pass_duration_id' => 'integer',
            'age_category_id' => 'integer',
            'price_eur' => 'decimal:2',
        ];
    }

    public function territory(): BelongsTo
    {
        return $this->belongsTo(territories::class, 'territory_id');
    }

    public function duration(): BelongsTo
    {
        return $this->belongsTo(pass_durations::class, 'pass_duration_id');
    }

    public function ageCategory(): BelongsTo
    {
        return $this->belongsTo(age_categories::class, 'age_category_id');
    }
}