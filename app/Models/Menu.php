<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = [
        'name',
        'category',
        'price_per_kilo',
        'stock',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
