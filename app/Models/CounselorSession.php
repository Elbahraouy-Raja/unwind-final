<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CounselorSession extends Model
{
    protected $fillable = [
        'user_id',
        'preferred_at',
        'contact_method',
        'phone',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'preferred_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
