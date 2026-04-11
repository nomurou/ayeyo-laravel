<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'username または email を入力してください。',
            'password.required' => 'password を入力してください。',
        ]);

        $login = $validated['login'];
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $login,
            'password' => $validated['password'],
        ];

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'login' => '認証情報が正しくありません。',
                ])
                ->withInput($request->except('password'));
        }

        $request->session()->regenerate();

        return redirect('/home');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect('/home');
        }

        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'display_name' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'email.required' => 'email を入力してください。',
            'email.email' => '正しい email 形式で入力してください。',
            'email.unique' => 'その email は既に使われています。',
            'username.required' => 'username を入力してください。',
            'username.unique' => 'その username は既に使われています。',
            'display_name.required' => '表示名を入力してください。',
            'password.required' => 'password を入力してください。',
            'password.min' => 'password は8文字以上で入力してください。',
            'password.confirmed' => 'password確認が一致しません。',
        ]);

        $user = User::create([
            'name' => $validated['display_name'],
            'email' => $validated['email'],
            'username' => $validated['username'],
            'display_name' => $validated['display_name'],
            'password' => Hash::make($validated['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect('/home');
    }

    public function home()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        return view('home', [
            'user' => Auth::user(),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}
