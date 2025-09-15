<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['name', 'email', 'message'];

    public function getFormattedMessageAttribute()
    {
        return nl2br(e($this->message));
    }
}
