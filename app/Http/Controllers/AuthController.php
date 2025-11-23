<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function redirectToLogin()
    {
        return redirect()->route('login');
    }

    public function redirectToUserRegister()
    {
        return redirect()->route('register.user');
    }

    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $messages = [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ];

        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], $messages);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $user  = Auth::user();
            $token = Str::random(40);

            $user->remember_token = $token;
            $user->save();

            $cookieValue = $user->id.'|'.hash('sha256', $token);

            return redirect()
                ->route('home')
                ->cookie('librarium_autologin', $cookieValue, 60 * 24 * 30);
        }

        return back()->withErrors([
            'email' => 'Email atau password yang Anda masukkan salah.',
        ])->onlyInput('email');
    }

    // USER REGISTER
    public function showUserRegisterForm()
    {
        return view('auth.register-user');
    }

    public function registerUser(Request $request)
    {
        $messages = [
            'name.required'             => 'Nama wajib diisi.',
            'email.required'            => 'Email wajib diisi.',
            'email.email'               => 'Format email tidak valid.',
            'email.unique'              => 'Email sudah digunakan pengguna lain.',
            'password.required'         => 'Password wajib diisi.',
            'password.confirmed'        => 'Konfirmasi password tidak sesuai.',
            'password.min'              => 'Password minimal 6 karakter.',
            'identity_number.required'  => 'NIK wajib diisi.',
            'identity_number.digits'    => 'NIK harus berisi tepat 16 digit angka.',
            'identity_number.unique'    => 'NIK sudah terdaftar oleh pengguna lain.',
            'phone.required'            => 'Nomor HP wajib diisi.',
            'identity_card.required'    => 'Kartu identitas wajib diunggah.',
            'identity_card.image'       => 'Kartu identitas harus berupa gambar.',
            'identity_card.max'         => 'Ukuran file kartu identitas maksimal 2MB.',
        ];

        $data = $request->validate([
            'name'            => 'required|string|max:255',
            'email'           => 'required|email|unique:users,email',
            'password'        => 'required|confirmed|min:6',
            'identity_number' => 'required|digits:16|unique:users,identity_number',
            'phone'           => 'required|string',
            'identity_card'   => 'required|image|max:2048',
        ], $messages);

        if ($request->hasFile('identity_card')) {
            $path = $request->file('identity_card')->store('identity_cards', 'public');
            $data['identity_card_path'] = $path;
        }

        $data['role']     = 'user';
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        Auth::login($user);

        $token = Str::random(40);
        $user->remember_token = $token;
        $user->save();

        $cookieValue = $user->id.'|'.hash('sha256', $token);

        return redirect()
            ->route('home')
            ->cookie('librarium_autologin', $cookieValue, 60 * 24 * 30);
    }

    // ADMIN REGISTER
    public function showAdminRegisterForm()
    {
        return view('auth.register-admin');
    }

    public function registerAdmin(Request $request)
    {
        $messages = [
            'name.required'           => 'Nama wajib diisi.',
            'email.required'          => 'Email wajib diisi.',
            'email.email'             => 'Format email tidak valid.',
            'email.unique'            => 'Email sudah digunakan pengguna lain.',
            'password.required'       => 'Password wajib diisi.',
            'password.confirmed'      => 'Konfirmasi password tidak sesuai.',
            'password.min'            => 'Password minimal 6 karakter.',
            'phone.required'          => 'Nomor HP wajib diisi.',
            'identity_card.required'  => 'Kartu tanda pegawai wajib diunggah.',
            'identity_card.image'     => 'Kartu tanda pegawai harus berupa gambar.',
            'identity_card.max'       => 'Ukuran file maksimal 2MB.',
        ];

        $data = $request->validate([
            'name'          => 'required|string|max:255',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|confirmed|min:6',
            'phone'         => 'required|string',
            'identity_card' => 'required|image|max:2048',
        ], $messages);

        if ($request->hasFile('identity_card')) {
            $path = $request->file('identity_card')->store('identity_cards', 'public');
            $data['identity_card_path'] = $path;
        }

        $data['role']     = 'admin';
        $data['password'] = Hash::make($data['password']);

        $user = User::create($data);

        Auth::login($user);

        $token = Str::random(40);
        $user->remember_token = $token;
        $user->save();

        $cookieValue = $user->id.'|'.hash('sha256', $token);

        return redirect()
            ->route('home')
            ->cookie('librarium_autologin', $cookieValue, 60 * 24 * 30);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->withCookie(Cookie::forget('librarium_autologin'));
    }
}
