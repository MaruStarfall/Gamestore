<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestGame extends Model
{
    use HasFactory;

    protected $table = 'requests';

    protected $fillable = [
        'customer_id',
        'title',
        'storyline',
        'budget',
        'status',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
    // App/Models/RequestGame.php
    public function lock()
{
    return $this->hasOne(RequestLock::class, 'request_id');
}

}
