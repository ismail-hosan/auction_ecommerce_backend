<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable = [
        'product_bid_id',
        'user_id',
        'amount',
        'payment_method',
        'transaction_id',
        'status',
    ];
}
