<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'slug',
        'image',
        'trending',
        'popular',
        'status',
    ];

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Get Sub Category
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function subcategories()
    {
        return $this->hasMany(SubCategory::class);
    }

}
