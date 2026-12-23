<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => __('titles.email_required'),
            'email.email' => __('titles.email_invalid'),
        ]);

        Password::sendResetLink($request->only('email'));

        return back()->with('status', __('titles.reset_link_sent'));
    }
}
