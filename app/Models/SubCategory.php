<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubCategory extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'image',
        'trending',
        'popular',
    ];


    /**
     * Get Category of SubCategory
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     * @throws \Illuminate\Contracts\Container\BindingResolutionException
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
