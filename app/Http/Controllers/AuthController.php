<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Tampilkan form login
    public function index()
    {
        return view('auth.login', [
            'title' => 'Login',
        ]);
    }

    // Proses login
    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            Alert::success('Success', 'Login success!');
            return redirect()->intended('/dashboard');
        }

        Alert::error('Error', 'Email atau password salah!');
        return redirect('/login')->withInput(); // biar user tidak isi ulang
    }

    // Tampilkan form register
    public function register()
    {
        return view('auth.register', [
            'title' => 'Register',
        ]);
    }

    // Proses register
    public function process(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'passwordConfirm' => 'required|same:password',
        ]);

        $validated['password'] = Hash::make($request->password);

        User::create($validated);

        Alert::success('Success', 'User has been registered successfully!');
        return redirect('/login');
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Alert::success('Success', 'Log out successful!');
        return redirect('/login');
    }
}
