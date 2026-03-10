<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthServices;
use Auth;
use Hash;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login(LoginRequest $loginRequest , AuthServices $authServices) {
            $user = $authServices->existeEmail($loginRequest->email);

            if (!$user) {
                return response()->json(
                    [
                        'error' => `Aucun compte n'est associé à cet email.`,
                    ],
                    401
                );
            }

            if (!Hash::check($loginRequest->password , $user->password)) {
                return response()->json(
                    [
                        'errore' => "Le mot de passe est incorrect.",
                    ],
                    401
                );
            }

            Auth::login($user);
            $token = $user->createToken('auth-token')->plainTextToken;

            return response()->json(
                [
                    'user' => $user,
                    'token' => $token
                ],
                200
            );
        }
}
