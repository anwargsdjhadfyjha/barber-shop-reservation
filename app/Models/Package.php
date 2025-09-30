<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    protected $fillable = ['title','price','items','description','image','active'];

    protected $casts = [
        'items'  => 'array',
        'price'  => 'decimal:2',
        'active' => 'boolean',
    ];
}
