<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    private $apiUrl = 'http://localhost:3000/api';
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.auth');
    }

    public function register(Request $request): RedirectResponse
    {
        Http::post($this->apiUrl . '/users', [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'phone_number' => $request->input('phone_number'),
            'role' => $request->input('role'),
        ]);
        return redirect()->route('login');
    }

    public function login(Request $request): RedirectResponse
    {
        $login = Http::post($this->apiUrl . '/login', [
            'email' => $request->input('email'),
            'password' => $request->input('password'),
        ]);

        // dd($login->json());
        if ($login->successful()) {
            session([
                'jwt_token' => $login->json()['data']['token'], // simpan token ke session
                'jwt_user' => $login->json()['data']['user'], // simpan user info ke session
            ]);
            return redirect('/');
        } else {
            return redirect()->back()->withErrors(['error' => 'Invalid credentials']);
        }

    }

    public function logout(Request $request): RedirectResponse
    {
        Session::forget('jwt_token');
        Session::forget('jwt_user');

        return redirect('/');
        // return redirect('/login')->with('message', 'Berhasil logout.');
    }
}
