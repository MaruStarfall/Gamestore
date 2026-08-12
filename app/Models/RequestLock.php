<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestLock extends Model
{
    use HasFactory;

    protected $fillable = ['request_id', 'locked'];

    public function requestGame()
    {
        return $this->belongsTo(RequestGame::class, 'request_id');
    }
}
