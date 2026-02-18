<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bet extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'creator_id',
        'description',
        'amount',
        'status',
        'winner_id',
        'target_user_id',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_user_id');
    }

    public function users()
    {
        return $this->belongsToMany(User::class)->withPivot('prediction', 'amount');
    }

    public function winner()
    {
        return $this->belongsTo(User::class, 'winner_id');
    }
}
