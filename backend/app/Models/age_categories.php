<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class age_categories extends Model
{
    use HasFactory;

    protected $table = 'age_categories';

    protected $fillable = [
        'code',
        'name',
    ];

    public function passes(): HasMany
    {
        return $this->hasMany(passes::class, 'age_category_id');
    }
}