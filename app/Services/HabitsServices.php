<?php

namespace App\Services;

use App\Models\Habit;

class HabitsServices {
    public function createHabit(array $data) {
        return Habit::create($data);
    }
}