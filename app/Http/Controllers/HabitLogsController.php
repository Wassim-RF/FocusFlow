<?php

namespace App\Http\Controllers;

use App\Http\Requests\HabitLogsRequest;
use App\Http\Requests\HabitRequest;
use App\Services\HabitLogsServices;
use Illuminate\Http\Request;

class HabitLogsController extends Controller
{
    public function HabitDone(Request $request , HabitLogsRequest $habitLogsRequest , $id , HabitLogsServices $habitLogsServices) {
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

        $isDonneToday = $habitLogsServices->isDonneToday($habit->id);

        if ($isDonneToday) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Vous avez déjà complété cette habitude aujourd'hui."
                ],
                409
            );
        }

        $data = [
            'habit_id' => $habit->id,
            'note' => $habitLogsRequest->note
        ];

        $log = $habitLogsServices->createHabitLogs($data);

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'habit' => $habit,
                    'log' => $log
                ],
                "message" => "Habitude complétée avec succès."
            ],
            201
        );
    }

    public function logsHistorique(Request $request , $id) {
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

        $logs = $habit->logs;

        if (!$logs) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'a accune log."
                ],
                404
            );
        }

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'habit' => $habit,
                    'logs' => $logs
                ],
                "message" => "L'histoque d'habitude."
            ],
            201
        );
    }

    public function suprimeLog(Request $request , $id , $logId) {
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

        $log = $habit->logs()->find($logId);

        if (!$log) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Cette habitude n'a pas cette logs."
                ],
                404
            );
        }

        $log->delete();

        return response()->json(
            [
                "success" => true,
                "data" => [],
                "message" => "L'histoque d'habitude."
            ],
            201
        );
    }

    public function userStatics(Request $request , $id , HabitLogsServices $habitLogsServices) {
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
                    'streak' => $habitLogsServices->habitStreak($habit),
                    'longest_streak' => $habitLogsServices->habitLongestStreak($habit),
                    'complation_total' => $habitLogsServices->habitComplitionTotal($habit),
                    'complation_rate_thisMounth' => $habitLogsServices->habitComplitionRateInMounth($habit)
                ],
                "message" => "L'histoque d'habitude."
            ],
            201
        );
    }

    public function overview(Request $request , HabitLogsServices $habitLogsServices) {
        $user = $request->user();
        $habit = $user->habits();

        if (!$habit) {
            return response()->json(
                [
                    "success" => false,
                    "data" => [],
                    "message" => "Vous n'avez accune habitude."
                ],
                404
            );
        }

        return response()->json(
            [
                "success" => true,
                "data" => [
                    'totalHabit' => $habitLogsServices->totalHabit($user),
                    'totalActiveHabit' => $habitLogsServices->totalActiveHabit($user),
                    'completedTodayHabit' => $habitLogsServices->completedTodayHabit($user)
                ],
                "message" => "L'histoque d'habitude."
            ],
            201
        );
    }
}
