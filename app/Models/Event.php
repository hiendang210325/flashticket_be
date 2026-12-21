<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'category',
        'starts_at',
        'location',
        'price',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'immutable_datetime',
            'price' => 'integer',
        ];
    }
}
