<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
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
        'role',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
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
        ];
    }
    public function games()
{
    return $this->hasMany(Game::class, 'customer_id');
}

public function requests()
{
    return $this->hasMany(RequestGame::class, 'customer_id');
}

public function payments()
{
    return $this->hasMany(Payment::class, 'customer_id');
}

public function chats()
{
    return $this->hasMany(Chat::class, 'customer_id');
}

public function chatMessages()
{
    return $this->hasMany(ChatMessage::class, 'sender_id');
}

public function laporan()
{
    return $this->hasMany(Laporan::class, 'customer_id');
}
public function ratings()
{
    return $this->hasMany(GameRating::class, 'customer_id');
}


}
