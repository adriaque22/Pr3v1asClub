<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Event extends Model implements HasMedia
{
    use HasFactory, InteractsWithMedia;

    protected $fillable = [
        'title',
        'description',
        'location',
        'date',
        'image',
        'is_private',
        'creator_id',
        'status',
        'is_premium_only',
    ];

    protected $casts = [
        'date' => 'datetime',
        'is_private' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function participants()
    {
        return $this->belongsToMany(User::class)->withPivot('status', 'role');
    }

    public function bets()
    {
        return $this->hasMany(Bet::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
