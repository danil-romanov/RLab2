<?php

namespace App\Models;
use App\Models\Order;


use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    protected $fillable = ['name', 'price'];

    protected $casts = [
        'price' => 'integer',
    ];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class);
    }
}
