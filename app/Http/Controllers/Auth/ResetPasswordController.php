<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\View\View;

class ResetPasswordController extends Controller
{
    public function create(Request $request, string $token): View
    {
        $email = (string) $request->query('email', '');
        $user = Password::getUser(['email' => $email]);
        $tokenIsValid = $user && Password::tokenExists($user, $token);

        return view('auth.reset_password', [
            'token' => $token,
            'email' => $email,
            'tokenIsValid' => $tokenIsValid,
        ]);
    }
}
