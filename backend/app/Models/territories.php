<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class territories extends Model
{
    use HasFactory;

    protected $table = 'territories';

    protected $fillable = [
        'name',
        'slug',
        'is_global',
        'price_category',
        'description',
        'flag_path',
        'image_path',
        'requires_european_residency',
    ];

    protected function casts(): array
    {
        return [
            'is_global' => 'boolean',
            'requires_european_residency' => 'boolean',
        ];
    }

    public function passes(): HasMany
    {
        return $this->hasMany(passes::class, 'territory_id');
    }
}