<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class pass_durations extends Model
{
    use HasFactory;

    protected $table = 'pass_durations';

    protected $fillable = [
        'pass_type',
        'travel_days',
        'validity_period_days',
        'display_label',
    ];

    protected function casts(): array
    {
        return [
            'travel_days' => 'integer',
            'validity_period_days' => 'integer',
        ];
    }

    public function passes(): HasMany
    {
        return $this->hasMany(passes::class, 'pass_duration_id');
    }
}