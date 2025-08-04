<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SuspiciousActivityMonitor extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table = "suspicious_activity_monitors";

    protected $fillable = [
        'user_id',
        'name',
        'slug',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}