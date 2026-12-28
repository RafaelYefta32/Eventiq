<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.backend.api_url');
    }
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.auth');
    }

    public function register(Request $request): RedirectResponse
    {
        try {
            $register = Http::timeout(15)->post($this->apiUrl . '/users/create', [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'phone_number' => $request->input('phone_number'),
                'role' => $request->input('role'),
            ]);
            if ($register->successful()) {
                session()->flash('success', 'Registrasi Berhasil, Silahkan Login');
                return redirect()->route('login');
            }
            return redirect()->back()->withErrors(['error' => $register->json('message') ?? 'Registrasi gagal (HTTP ' . $register->status() . ')']);
        } catch (\Throwable $e) {
            error_log('EVENTIQ_API_EXC register: url=' . $this->apiUrl . '/users/create msg=' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Gagal terhubung ke server backend']);
        }
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $login = Http::timeout(15)->post($this->apiUrl . '/login', [
                'email' => $request->input('email'),
                'password' => $request->input('password'),
            ]);
        } catch (\Throwable $e) {
            error_log('EVENTIQ_API_EXC login: url=' . $this->apiUrl . '/login msg=' . $e->getMessage());
            return redirect()->back()->withErrors(['error' => 'Gagal terhubung ke server backend']);
        }

        if ($login->successful() && isset($login->json()['data']['user'])) {
            session([
                'jwt_token' => $login->json()['data']['token'], // simpan token ke session
                'jwt_user' => $login->json()['data']['user'], // simpan user info ke session
            ]);

            session()->flash('success', 'Welcome, '.$login->json()['data']['user']['name']);

            if($login->json()['data']['user']['role'] == 'Admin') {
                return redirect('/admin/dashboard');
            } else if ($login->json()['data']['user']['role'] == 'Member') {
                return redirect('/');
            } else if ($login->json()['data']['user']['role'] == 'Keuangan') {
                return redirect('/keuangan/dashboard'); 
            } else if ($login->json()['data']['user']['role'] == 'Panitia') {
                return redirect('/panitia/dashboard'); 
            } else {
                return redirect('/'); 
            }
            
        } else {
            return redirect()->back()->withErrors(['error' => $login->json('message') ?? 'Login gagal (HTTP ' . $login->status() . ')']);
        }

    }

    public function logout(Request $request): RedirectResponse
    {
        Session::forget('jwt_token');
        Session::forget('jwt_user');

        session()->flash('success', 'Berhasil Logout');
        return redirect('/');
        // return redirect('/login')->with('message', 'Berhasil logout.');
    }
}
