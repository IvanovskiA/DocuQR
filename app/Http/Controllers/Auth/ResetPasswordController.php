<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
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

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => __('titles.email_required'),
            'email.email' => __('titles.email_invalid'),
            'password.required' => __('titles.password_required'),
            'password.min' => __('titles.password_min'),
            'password.confirmed' => __('titles.passwords_mismatch'),
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password): void {
                $user->forceFill(['password' => $password])->save();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withErrors(['email' => __('titles.reset_token_invalid')]);
        }

        return redirect()->route('login')->with('status', __('titles.password_reset_success'));
    }
}
