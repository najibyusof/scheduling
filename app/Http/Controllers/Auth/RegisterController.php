<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'pwd' => 'required|string|min:4|confirmed',
        ]);

        $username = $request->input('username') ?: strtolower(strtok($data['email'], '@'));
        $base = $username;
        $i = 1;
        while (User::where('username', $username)->exists()) {
            $username = $base.$i++;
        }

        $user = User::create([
            'users_id' => generateId('US', 'users', 'users_id'),
            'name' => $data['name'],
            'username' => $username,
            'email' => $data['email'],
            'pwd' => Hash::make($data['pwd']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/home');
    }
}
