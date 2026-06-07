<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CreditLog extends Model
{
    public $timestamps = false;

    protected $fillable = ['user_id', 'amount', 'reason'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
