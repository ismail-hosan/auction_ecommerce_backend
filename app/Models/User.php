<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Namu\WireChat\Traits\Chatable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable implements JWTSubject
{
    use Chatable;
    use Notifiable;
    use HasRoles;
    use HasFactory, Notifiable;
    use SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'country',
        'city',
        'state',
        'zip_code',
        'address',
        'phone',
        'lat',
        'lng',
        'type',
        'status',
        'is_banned',
        'is_admin',
        'last_bid_payment_intent',
        'onboard_complete'
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'is_admin',
        'stripe_customer_id',
        'card_last',
        'otp',
        'otp_created_at',
        'otp_token',
        'lat',
        'lng',
        'status',
        'created_at',
        'updated_at',
        'last_bid_payment_intent',
    ];

    protected $appends = ['card_attributes'];

    protected $casts = [
        'card_attributes' => 'boolean',
        'is_banned'       => 'boolean',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function getCardAttributesAttribute()
    {
        return $this->stripe_customer_id && $this->card_last ? true : false;
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(BookMark::class);
    }

    public function isAuctionActive()
    {
        return now()->lessThanOrEqualTo($this->auction_end_time);
    }

    public function canCreateChats(): bool
    {
        return $this->hasVerifiedEmail() && ! $this->is_banned;
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->avatar ?? null;
    }

    public function getDisplayNameAttribute(): ?string
    {
        return ucfirst($this->name) ?? 'Anonymous';
    }

    public function searchChatables(string $query)
    {
        $searchableFields = ['name', 'email'];
        return User::where(function ($queryBuilder) use ($searchableFields, $query) {
            foreach ($searchableFields as $field) {
                $queryBuilder->orWhere($field, 'LIKE', '%' . $query . '%');
            }
        })
            ->where('is_banned', false)
            ->limit(20)
            ->get();
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function bids(): HasMany
    {
        return $this->hasMany(ProductBid::class);
    }

    public function suspiciousActivities()
    {
        return $this->hasMany(SuspiciousActivityMonitor::class);
    }

    public function ban()
    {
        $this->update(['is_banned' => true]);
    }

    public function isBanned()
    {
        return $this->is_banned;
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'user_id');
    }
}
