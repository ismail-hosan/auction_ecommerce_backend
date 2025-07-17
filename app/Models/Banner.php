<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{

    // protected $table = "banners";
protected $fillable = ['title', 'sub_title', 'image', 'button_text', 'slug', 'category_id', 'status'];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}
