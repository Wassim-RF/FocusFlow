<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserInfoController extends Controller
{
    public function info(Request $request) {
        $user = $request->user();

        return response()->json(
            [
                    "success" => true, 
                    "data" => [
                        'user' => $user
                    ], 
                    "message" => "Votre  info"
                ],
            200
        );
    }
}
