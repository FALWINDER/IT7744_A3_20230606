<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Http\Requests\LoginRequest; // Import the new LoginRequest
use App\Http\Requests\RegisterRequest; // Import the new RegisterRequest

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request) // Use LoginRequest for validation
    {
        $credentials = $request->only('email', 'password'); // Get validated credentials

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->is_admin) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('user.dashboard');
        }

        throw ValidationException::withMessages([
            'email' => [trans('auth.failed')],
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function showRegistrationForm()
    {
        return view('auth.register'); // Assuming a register.blade.php will be created
    }

    public function register(RegisterRequest $request) // Use RegisterRequest for validation
    {
        $user = User::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => ['required', 'string', 'min:1'],
        ]);

        Auth::login($user);

        return redirect()->route('dashboard'); // Redirect to dashboard after registration
    }
}
