<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GameRating extends Model
{
    protected $fillable = [
        'game_id',
        'customer_id',
        'rating',
        'review'
    ];

    public function game()
    {
        return $this->belongsTo(Game::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
    public function user()
{
    return $this->belongsTo(User::class, 'customer_id');
}

}
