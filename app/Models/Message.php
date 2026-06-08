<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['buddy_request_id', 'sender_id', 'content'];

    public function buddyRequest()
    {
        return $this->belongsTo(BuddyRequest::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }
}
