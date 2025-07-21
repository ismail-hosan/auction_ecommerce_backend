<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'images',
        'description',
        'user_id',
        'category_id',
        'sub_category_id',
        'country',
        'city',
        'address',
        'stock',
        'type',
        'bid',
        'ship_within',
        'price',
        'starting_price',
        'auction_end_at',
        'winner_id',
        'status',
    ];

    /**
     * Type Casting
     * @return array
     */
    protected $casts = [
        'images'         => 'array',
        'auction_end_at' => 'datetime',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
        'bookmarked'     => 'boolean',
    ];

    /**
     * Get Product Category
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get Product User
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get Product Winner
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }

    /**
     * Product Bids
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function bids()
    {
        return $this->hasMany(ProductBid::class)->with('user')->orderBy('amount', 'desc');
    }

    // Define the accessor
    public function getHighestBidAttribute()
    {
        return $this->hasOne(ProductBid::class)->max('amount');
    }

    /**
     * Get First Image
     * @return string
     */
    public function getFirstImageAttribute()
    {
        return $this->images[0];
    }

    /**
     * Get Product Properties
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function properties()
    {
        return $this->hasMany(ProductProperty::class);
    }

    public function subcategory()
    {
        return $this->belongsTo(SubCategory::class, 'sub_category_id');
    }

    // public function product()
    // {
    //     return $this->belongsTo(Product::class);
    // }

    /**
     * Get Product Bookmarks
     * @return BelongsTo
     */
    public function bookmarks()
    {
        return $this->belongsTo(BookMark::class);
    }

    /**
     * Get Bookmart Attribuite
     * @return bolean
     */
    public function getBookmarkedAttribute(): bool
    {
        return $this->bookmarks()->where('user_id', auth()->id())->exists();
    }

}
