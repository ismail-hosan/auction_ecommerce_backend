<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Namu\WireChat\Traits\Chatable;
use Spatie\Permission\Traits\HasRoles;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use Chatable;

    use Notifiable;
    use HasRoles;

    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'country',
        'city',
        'address',
        'phone',
        'lat',
        'lng',
        'type',
        'status',
        'is_admin',
        'last_bid_payment_intent',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'is_admin',
        'stripe_customer_id',
        'card_last',
        'otp',
        'otp_created_at',
        'otp_token',
        'stripe_account_id',
        'onboard_complete',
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
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Implement JWTSubject methods
    public function getJWTIdentifier()
    {
        return $this->getKey(); // Typically the user ID
    }

    public function getJWTCustomClaims()
    {
        return []; // Add any custom claims here
    }

    /**
     * Get the card setup status for the user.
     *
     * @return bool
     */
    public function getCardAttributesAttribute()
    {
        return $this->stripe_customer_id && $this->card_last ? true : false;
    }

    /**
     * Get Book Marks
     * @return \Illuminate\Http\Response
     */
   

    public function bookmarks(): HasMany
    {
        return $this->hasMany(BookMark::class);
    }

    public function isAuctionActive()
    {
        return now()->lessThanOrEqualTo($this->auction_end_time);
    }

    // Custom logic for allowing chat creation
    public function canCreateChats(): bool
    {
        return $this->hasVerifiedEmail();
    }

    /**
     * Returns the URL for the user's cover image (avatar).
     * Adjust the 'avatar_url' field to your database setup.
     */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->avatar ?? null;
    }

    /**
     * Returns the display name for the user.
     * Modify this to use your preferred name field.
     */
    public function getDisplayNameAttribute(): ?string
    {
        return ucfirst($this->name) ?? 'Anonymous';
    }

    /**
     * Search for users when creating a new chat or adding members to a group.
     * Customize the search logic to limit results, such as restricting to friends or eligible users only.
     */
    public function searchChatables(string $query)
    {
        $searchableFields = ['name', 'email'];
        return User::where(function ($queryBuilder) use ($searchableFields, $query) {
            foreach ($searchableFields as $field) {
                $queryBuilder->orWhere($field, 'LIKE', '%' . $query . '%');
            }
        })
            ->limit(20)
            ->get();
    }


    public function bids()
    {
        return $this->hasMany(ProductBid::class);
    }
    
}
