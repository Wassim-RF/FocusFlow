<?php

namespace App\Http\Controllers;

use App\Services\HabitsServices;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function showAllUserHabit(HabitsServices $habitsServices , Request $request) {
        $user = $request->user();
        $habits = $user->habits();

        if (!$habits) {
            return response()->json(
                [
                    'message' => "Il n ya acunne habits pour vous"
                ]
            );
        }

        return response()->json(
            [
                'habits' => $habits
            ],
            200
        );
    }
}
