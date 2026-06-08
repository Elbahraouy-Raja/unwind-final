<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BuddyRequest extends Model
{
    protected $fillable = ['requester_id', 'buddy_id', 'status', 'matched_at'];

    protected function casts(): array
    {
        return [
            'matched_at' => 'datetime',
        ];
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    public function buddy()
    {
        return $this->belongsTo(User::class, 'buddy_id');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function involves(User|int $user): bool
    {
        $userId = $user instanceof User ? $user->id : $user;

        return (int) $this->requester_id === (int) $userId
            || (int) $this->buddy_id === (int) $userId;
    }
}
