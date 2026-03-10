<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterRequest;
use App\Services\AuthServices;
use Auth;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    public function register(RegisterRequest $registerRequest , AuthServices $authServices) {
            $user = $authServices->existeEmail($registerRequest->email);
            if ($user) {
                return response()->json([
                        'message' => 'existe email'
                    ]);
            }

            $data = [
                'name' => $registerRequest->name,
                'email' => $registerRequest->email,
                'password' => $registerRequest->password
            ];

            $newUser = $authServices->createAccount($data);

            Auth::login($newUser);
            $token = $newUser->createToken('auth-token')->plainTextToken;

            return response()->json(
                [
                        'user' => $newUser,
                        'token' => $token
                    ] , 
                    201
            );
        }
}
