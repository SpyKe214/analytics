<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Analytic;
use App\Models\ExceptionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function profile()
    {
        return view('auth.profile', ['user' => Auth::user()]);
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);

        try {
            $user = User::create([
                'name'     => $request->name,
                'email'    => $request->email,
                'password' => Hash::make($request->password),
            ]);

            Auth::login($user);
            Analytic::track('user_registered');

            return redirect()->route('products.index')->with('success', 'Cuenta creada correctamente.');
        } catch (\Throwable $e) {
            ExceptionLog::record('AuthController@register', $e);
            return back()->with('error', 'Error al crear la cuenta.');
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        try {
            if (Auth::attempt($credentials)) {
                $request->session()->regenerate();
                Analytic::track('user_logged_in');
                return redirect()->route('products.index')->with('success', 'Sesión iniciada.');
            }
            return back()->with('error', 'Credenciales incorrectas.');
        } catch (\Throwable $e) {
            ExceptionLog::record('AuthController@login', $e);
            return back()->with('error', 'Error interno al iniciar sesión.');
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('products.index');
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email,' . Auth::id(),
            'password' => 'nullable|min:6|confirmed',
        ]);

        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            $data = [
                'name'  => $request->name,
                'email' => $request->email,
            ];

            if ($request->filled('password')) {
                $data['password'] = Hash::make($request->password);
            }

            $user->update($data);

            return back()->with('success', 'Datos actualizados correctamente.');
        } catch (\Throwable $e) {
            ExceptionLog::record('AuthController@updateProfile', $e);
            return back()->with('error', 'No se pudieron actualizar los datos.');
        }
    }

    public function deleteAccount(Request $request)
    {
        try {
            /** @var \App\Models\User $user */
            $user = Auth::user();
            Auth::logout();
            $user->delete();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('products.index')->with('success', 'Cuenta eliminada permanentemente.');
        } catch (\Throwable $e) {
            ExceptionLog::record('AuthController@deleteAccount', $e);
            return back()->with('error', 'Error al eliminar la cuenta.');
        }
    }
}