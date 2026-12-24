<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('gentelella.profile');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->merge([
            'name' => trim((string) $request->input('name', '')),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'required_with:password_confirmation', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => __('titles.full_name_required'),
            'email.required' => __('titles.email_required'),
            'email.email' => __('titles.email_invalid'),
            'email.unique' => __('titles.email_taken'),
            'password.required_with' => __('titles.password_required_with'),
            'password.min' => __('titles.password_min'),
            'password.confirmed' => __('titles.passwords_mismatch'),
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()
            ->route('gentelella.profile')
            ->with('status', __('titles.profile_updated'));
    }
}
