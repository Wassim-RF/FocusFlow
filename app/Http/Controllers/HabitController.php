<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitRequest;
use App\Services\HabitsServices;
use Illuminate\Http\Request;

class HabitController extends Controller
{
    public function showAllUserHabit(Request $request) {
        $user = $request->user();
        $habits = $user->habits;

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

    public function createHabit(HabitsServices $habitsServices , HabitRequest $habitRequest , Request $request) {
        $user = $request->user();

        $data = [
            'title' => $habitRequest->title,
            'user_id' => $user->id
        ];

        $habit = $habitsServices->createHabit($data);

        return response()->json(
            [
                'habit' => $habit
            ],
            201
        );
    }

    public function afficherUneHabit($id , Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json(
                [
                    'message' => "Cette habit n'existe pas."
                ]
            );
        }

        return response()->json(
            [
                'habit' => $habit
            ],
            200
        );
    }

    public function updateHabit($id , Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json([
                'message' => "Cette habit n'existe pas."
            ], 404);
        }


        $habit->update([
            'title' => $request->title
        ]);

        return response()->json(
            [
                'habit' => $habit
            ],
            200
        );
    }

    public function deleteHabit($id , Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json([
                'message' => "Cette habit n'existe pas."
            ], 404);
        }

        $habit->delete();

        return response()->json(
            [
                'message' => 'Habit supprimer en succe'
            ],
            200
        );
    }
}
