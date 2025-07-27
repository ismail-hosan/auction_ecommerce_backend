<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{

    protected $table = 'payments';

    protected $fillable = [
        'product_bid_id',
        'user_id',
        'order_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
    ];


    protected $casts = [
        'amount' => 'decimal:2',
        'status' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function productBid()
    {
        return $this->belongsTo(ProductBid::class);
    }

    public function order()
    {
        return $this->hasOne(Order::class);
    }
}
