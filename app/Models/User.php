<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['university_id', 'anonymous_token', 'credits', 'role', 'is_buddy', 'burnout_flagged', 'crisis_mode', 'tier', 'name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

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

    public function buddyRequests()
    {
        return $this->hasMany(BuddyRequest::class, 'requester_id');
    }

    public function requestedBuddyRequests()
    {
        return $this->buddyRequests();
    }

    public function buddyMatches()
    {
        return $this->hasMany(BuddyRequest::class, 'buddy_id');
    }

    public function buddySessionsAsHelper()
    {
        return $this->buddyMatches();
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function creditLogs()
    {
        return $this->hasMany(CreditLog::class);
    }

    public function counselorSessions()
    {
        return $this->hasMany(CounselorSession::class);
    }
}
