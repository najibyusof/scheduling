<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)
            ->orWhere('email', $request->username)
            ->first();

        if (! $user || ! Hash::check($request->password, $user->pwd)) {
            throw ValidationException::withMessages([
                'username' => [trans('auth.failed')],
            ]);
        }

        if (strtoupper((string) $user->isActive) !== 'Y') {
            throw ValidationException::withMessages([
                'username' => ['Your account is inactive. Please contact an administrator.'],
            ]);
        }

        $role = $user->rolesession;

        if (! $role || strtoupper((string) $role->isActive) !== 'Y') {
            throw ValidationException::withMessages([
                'username' => ['Your account has no active role assigned.'],
            ]);
        }

        if (! $user->roles()->where('roles.id', $role->id)->exists()) {
            throw ValidationException::withMessages([
                'username' => ['Your account role assignment is invalid. Please contact an administrator.'],
            ]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended('/home');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            User::where('users_id', $user->users_id)->update([
                'current_role' => $user->role_id,
                'current_campus' => $user->campus_id,
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
