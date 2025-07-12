<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductBid extends Model
{
    protected $fillable = [
        'user_id',
        'product_id',
        'amount',
    ];

    /**
     * Get Bidder user
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
