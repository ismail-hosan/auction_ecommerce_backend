<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Suspicious extends Model
{
    protected $table = "suspicious";

    protected $fillable = [
        'name',
        'slug',
        'status'
    ];

}
