<?php
namespace App\Models;

use Illuminate\Http\Request;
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

    /**
     * sccessor for avater attribute
     * @param mixed $url
     * @return string
     */
    public function getImageAttribute($url): string
    {
        if ($url) {
            if (strpos($url, 'http://') === 0 || strpos($url, 'https://') === 0) {
                return $url;
            } else {
                return asset($url);
            }
        } else {
            return asset('backend/app-assets/images/avatars/1.png');
        }
    }

    public function banners()
    {
        return $this->hasMany(Banner::class);
    }



}
