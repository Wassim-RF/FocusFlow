<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\UserInfoController;
use App\Http\Controllers\HabitController;
use App\Http\Controllers\HabitLogsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('test' , function () {
    return response()->json();
});

Route::post('register' , [RegisterController::class , 'register']);
Route::post('login' , [LoginController::class , 'login']);

Route::middleware('auth:sanctum')->group(function() {
    Route::get('me' , [UserInfoController::class , 'info']);
    // logout
    Route::post('logout' , [LogoutController::class , 'logout']);

    /* habits */
    // get
    Route::get('habits' , [HabitController::class , 'showAllUserHabit']);
    Route::get('habits/{id}' , [HabitController::class , 'afficherUneHabit']);

    //post
    Route::post('habits' , [HabitController::class , 'createHabit']);

    //put
    Route::put('habits/{id}' , [HabitController::class , 'updateHabit']);

    //delete
    Route::delete('habits/{id}' , [HabitController::class , 'deleteHabit']);

    /* Habit Logs */
    //get
    Route::get('habits/{id}/logs' , [HabitLogsController::class , 'logsHistorique']);
    Route::get('habits/{id}/stats' , [HabitLogsController::class , 'userStatics']);
    Route::get('stats/overview' , [HabitLogsController::class , 'overview']);

    //post
    Route::post('habits/{id}/logs' , [HabitLogsController::class , 'HabitDone']);

    //delete
    Route::delete('habits/{id}/logs/{logId}' , [HabitLogsController::class , 'suprimeLog']);
});