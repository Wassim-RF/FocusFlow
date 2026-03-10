<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $fillable = [
        'title',
        'target_days',
        'user_id'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }
}
