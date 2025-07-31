<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'percentage',
        'stripe_tax_rate_id',
    ];
}
