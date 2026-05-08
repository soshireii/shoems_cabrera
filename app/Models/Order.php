<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $table = 'orders';
    protected $fillable = [
        'shoe_id',
        'customer_id',
        'quantity',
        'total_price',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function shoe()
    {
        return $this->belongsTo(ShoeProduct::class, 'shoe_id');
    }
}
