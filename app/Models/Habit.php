<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Habit extends Model
{
    protected $fillable = [
        'title',
        'description',
        'frequency',
        'target_days',
        'color',
        'is_Active',
        'user_id'
    ];

    public function user() {
        return $this->belongsTo(User::class , 'user_id');
    }

    public function logs() {
        return $this->hasMany(habit_logs::class , 'habit_id');
    }
}
