<?php

namespace App\Models;
use Illuminate\Database\Eloquent\SoftDeletes;

use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    use SoftDeletes;
    protected $fillable = [
        'user_id', 
        'payment_id', 
        'cart_id', 
        'order_number', 
        'total_amount', 
        'currency', 
        'status', 
        'shipping_address', 
        'notes', 
        'ordered_at'
    ];
    public function user() { 
        return $this->belongsTo(User::class); 
    }
    public function payment() { 
        return $this->belongsTo(Payment::class);
    }
    public function cart() { 
        return $this->belongsTo(Cart::class);
    }
    public function orderItems() { 
        return $this->hasMany(OrderItem::class); 
    }
}
