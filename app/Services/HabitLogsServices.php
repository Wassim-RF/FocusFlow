<?php

namespace App\Services;

use App\Models\Habit;
use App\Models\habit_logs;

class HabitLogsServices {
    public function createHabitLogs(array $data) {
        return habit_logs::create($data);
    }

    public function isDonneToday($id) {
        $habit = Habit::find($id);
        return $habit->logs()->where('logged_at' , today())->exists();
    }
}