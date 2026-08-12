<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'price',
        'promo_price',
        'is_custom',
        'customer_id',
        'status',
        'file_path',
        'progress_status', 'progress_value', 'progress_unit',
    ];

    // Relasi
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function images()
    {
        return $this->hasMany(GameImage::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }
    public function requestByCustomer()
{
    return $this->belongsTo(User::class, 'customer_id');
}
public function ratings()
{
    return $this->hasMany(GameRating::class);
}

public function averageRating()
{
    return $this->ratings()->avg('rating');
}

}
