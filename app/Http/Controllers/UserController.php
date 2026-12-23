<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()->orderBy('name')->get();

        return view('gentelella.user_management', [
            'users' => $users,
            'totalUsers' => $users->count(),
            'adminCount' => $users->where('role', 'admin')->count(),
            'userCount' => $users->where('role', 'user')->count(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'user'])],
        ], [
            'first_name.required' => __('titles.first_name_required'),
            'last_name.required' => __('titles.last_name_required'),
            'email.required' => __('titles.email_required'),
            'email.email' => __('titles.email_invalid'),
            'email.unique' => __('titles.email_taken'),
            'password.required' => __('titles.password_required'),
            'password.min' => __('titles.password_min'),
            'role.required' => __('titles.role_required'),
            'role.in' => __('titles.role_invalid'),
        ]);

        User::query()->create([
            'name' => trim($validated['first_name'].' '.$validated['last_name']),
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => $validated['role'],
        ]);

        return redirect()
            ->route('gentelella.user_management')
            ->with('status', __('titles.user_created'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'user'])],
        ], [
            'first_name.required' => __('titles.first_name_required'),
            'last_name.required' => __('titles.last_name_required'),
            'email.required' => __('titles.email_required'),
            'email.email' => __('titles.email_invalid'),
            'email.unique' => __('titles.email_taken'),
            'password.min' => __('titles.password_min'),
            'role.required' => __('titles.role_required'),
            'role.in' => __('titles.role_invalid'),
        ]);

        $payload = [
            'name' => trim($validated['first_name'].' '.($validated['last_name'] ?? '')),
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return redirect()
            ->route('gentelella.user_management')
            ->with('status', __('titles.user_updated'));
    }

    public function destroy(User $user): RedirectResponse
    {
        $adminCount = User::query()->where('role', 'admin')->count();

        if ($user->role === 'admin' && $adminCount <= 1) {
            return redirect()
                ->route('gentelella.user_management')
                ->with('error', __('titles.last_admin_cannot_delete'));
        }

        $user->delete();

        return redirect()
            ->route('gentelella.user_management')
            ->with('status', __('titles.user_deleted'));
    }
}
