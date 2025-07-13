<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CMS extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function gallery()
    {
        return $this->hasMany(Gallery::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class, 'c_m_s_id'); // Explicitly reference 'c_m_s_id'
    }
}
