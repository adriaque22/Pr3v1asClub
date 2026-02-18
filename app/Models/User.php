<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'bio',
        'avatar',
        'coins',
        'reputation',
        'is_premium',
        'is_admin',
        'premium_since',
        'last_monthly_reward_at',
        'instagram_handle',
        'last_spin_at',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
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
            'password' => 'hashed',
            'is_premium' => 'boolean',
            'is_admin' => 'boolean',
            'premium_since' => 'datetime',
            'last_monthly_reward_at' => 'datetime',
            'last_spin_at' => 'datetime',
        ];
    }

    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'creator_id');
    }

    public function events()
    {
        return $this->belongsToMany(Event::class)->withPivot('status', 'role');
    }

    public function createdBets()
    {
        return $this->hasMany(Bet::class, 'creator_id');
    }

    public function bets()
    {
        return $this->belongsToMany(Bet::class)->withPivot('prediction');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function ratingsReceived()
    {
        return $this->hasMany(Rating::class, 'rated_user_id');
    }
    
    public function getAverageRatingAttribute()
    {
        return $this->ratingsReceived()->avg('score') ?: 0;
    }
    public function items()
    {
        return $this->belongsToMany(Item::class, 'user_items')
                    ->withPivot('equipped')
                    ->withTimestamps();
    }
    public function getEquippedItemsAttribute()
    {
        return $this->items
            ->where('pivot.equipped', true)
            ->keyBy('type');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('avatar')
            ->singleFile();
    }

    public function getAvatarAttribute($value)
    {
        return $this->getFirstMediaUrl('avatar') ?: $value; // Only if media exists
    }

    /**
     * Give monthly reward of 5000 coins to premium users.
     */
    public function giveMonthlyPremiumReward()
    {
        if (!$this->is_premium || $this->is_admin) {
            return;
        }

        // Only give reward if it's the first time OR if at least 30 days have passed since last reward
        if (!$this->last_monthly_reward_at || $this->last_monthly_reward_at->addDays(30)->isPast()) {
            $this->increment('coins', 5000);
            $this->last_monthly_reward_at = now();
            $this->save();
        }
    }

    public function getIsPremiumAttribute($value)
    {
        return $value || $this->is_admin;
    }

    public function getCoinsAttribute($value)
    {
        if ($this->is_admin) {
            return 999999999;
        }
        return $value;
    }
}
