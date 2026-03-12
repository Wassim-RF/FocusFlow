<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class habit_logs extends Model
{
    protected $fillable = [
        'habit_id',
        'logged_at',
        'note',
    ];

    public $timestamps = false;

    protected $casts = [
        'logged_at' => 'datetime',
    ];

    public function habit() {
        return $this->belongsTo(Habit::class , 'habit_id');
    }
}
