<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShoeProduct extends Model
{
    protected $table = 'shoes';
    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'color',
        'stock',
        'price',
        'description',
    ];
}
