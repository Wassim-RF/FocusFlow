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
                    "success" => false, 
                    "data" => [], 
                    "message" => "Vous n'avez aucune habitude"
                ],
                401
            );
        }

        return response()->json(
            [
                "success" => true, 
                "data" => [
                    'habits' => $habits
                ], 
                "message" => "Voici vos habitudes"
            ],
            200
        );
    }

    public function createHabit(Request $request, HabitRequest $habitRequest, HabitsServices $habitsServices) {
        $user = $request->user();

        $data = [
            'title' => $habitRequest->title,
            'description' => $habitRequest->description,
            'frequency' => $habitRequest->frequency,
            'target_days' => $habitRequest->target_days,
            'color' => $habitRequest->color,
            'user_id' => $user->id
        ];

        $habit = $habitsServices->createHabit($data);

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'habit' => $habit
                ],
                "message" => "Habitude créée avec succès"
            ],
            201
        );
    }

    public function afficherUneHabit($id, Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'existe pas."
                ],
                404
            );
        }

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'habit' => $habit
                ],
                "message" => "Voici votre habitude"
            ],
            200
        );
    }

    public function updateHabit($id, Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'existe pas."
                ],
                404
            );
        }

        $habit->update([
            'title' => $request->title
        ]);

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'habit' => $habit
                ],
                "message" => "Habitude mise à jour avec succès"
            ],
            200
        );
    }

    public function deleteHabit($id, Request $request) {
        $user = $request->user();
        $habit = $user->habits()->find($id);

        if (!$habit) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'existe pas."
                ],
                404
            );
        }

        $habit->delete();

        return response()->json(
            [
                "success" => true,
                "data" => [],
                "message" => "Habitude supprimée avec succès"
            ],
            200
        );
    }
}
