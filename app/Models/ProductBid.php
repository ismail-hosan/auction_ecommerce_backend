<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBid extends Model
{
    protected $table = "product_bids";

    protected $fillable = [
        "product_id",
        "user_id",
        "amount",
        "is_winner"
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
