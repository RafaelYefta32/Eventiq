<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class UserController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.backend.api_url');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request, string $search)
    {
        if($search == "all"){
            $response = Http::get($this->apiUrl . '/users/' . $search);
            $users = $response->json();
    
            // Manual pagination
            $currentPage = request()->get('page', 1);
            $perPage = 5;
            $offset = ($currentPage - 1) * $perPage;
            $items = array_slice($users, $offset, $perPage);
    
            $paginatedUsers = new LengthAwarePaginator(
                $items,
                count($users),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );
    
            return view('admin.user')->with('users', $paginatedUsers);
        } else {
            $response = Http::get($this->apiUrl . '/users/' . $request->input('search'));
            $users = $response->json();

            // Manual pagination
            $currentPage = request()->get('page', 1);
            $perPage = 5;
            $offset = ($currentPage - 1) * $perPage;
            $items = array_slice($users, $offset, $perPage);
    
            $paginatedUsers = new LengthAwarePaginator(
                $items,
                count($users),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            return view('admin.user')->with('users', $paginatedUsers);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $create = Http::post($this->apiUrl . '/users/create', [
            'name' => $request->input('name'),
            'email' => $request->input('email'),
            'password' => $request->input('password'),
            'phone_number' => $request->input('phone_number'),
            'role' => $request->input('role'),
            'status' => $request->input('status'),
        ]);

        if($create->successful()){
            session()->flash('success', 'User Berhasil ditambahkan.');
    
            return redirect()->route('admin-user', ['search' => 'all']);
        }
        return redirect()->back()->withErrors(['error' => $create->json()['message']]);

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        
        $token = session('jwt_token');
        $user = session('jwt_user');

        if ($request->hasFile('profile_picture')) {
            // dd($request);
            $update = Http::withToken($token)
            ->attach(
                'profile_picture',
                $request->file('profile_picture')->get(),
                $request->file('profile_picture')->getClientOriginalName()
            )
            ->post($this->apiUrl . "/users/update/" . $id, [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'phone_number' => $request->input('phone_number'),
                'role' => $request->input('role'),
                'status' => $request->input('status'),
            ]);
        } else {
            
            $update = Http::withToken($token)
            ->post($this->apiUrl . "/users/update/" . $id, [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'phone_number' => $request->input('phone_number'),
                'role' => $request->input('role'),
                'status' => $request->input('status'),
            ]);
        }

        if($update->successful()){
            if($user['_id'] == $id){
                session([
                    'jwt_token' => session('jwt_token'), // simpan token ke session
                    'jwt_user' => $update->json()['user'], // simpan user info ke session
                ]);
            }
            session()->flash('success', 'Profile berhasil diupdate.');
            
            return redirect()->route('admin-user', ['search' => 'all']);
        }

        return back()->withErrors(['error' => $update->json('message')]);

    }

    public function profileUpdate(Request $request, string $id)
    {
        //
        
        $token = session('jwt_token');
        $user = session('jwt_user');

        if ($request->hasFile('profile_picture')) {
            // dd($request);
            $update = Http::withToken($token)
            ->attach(
                'profile_picture',
                $request->file('profile_picture')->get(),
                $request->file('profile_picture')->getClientOriginalName()
            )
            ->post($this->apiUrl . "/users/update/" . $id, [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'phone_number' => $request->input('phone_number'),
                'role' => $request->input('role'),
                'status' => $request->input('status'),
            ]);
        } else {
            
            $update = Http::withToken($token)
            ->post($this->apiUrl . "/users/update/" . $id, [
                'name' => $request->input('name'),
                'email' => $request->input('email'),
                'password' => $request->input('password'),
                'phone_number' => $request->input('phone_number'),
                'role' => $request->input('role'),
                'status' => $request->input('status'),
            ]);
        }

        if($update->successful()){
            if($user['_id'] == $id){
                session([
                    'jwt_token' => session('jwt_token'), // simpan token ke session
                    'jwt_user' => $update->json()['user'], // simpan user info ke session
                ]);
            }
            session()->flash('success', 'Profile berhasil diupdate.');
            
            if($user['role'] == "Admin"){
                return redirect()->route('admin-profile');
            } else if ($user['role'] == "Member") {
                return redirect()->route('profile');
            } else if ($user['role'] == "Panitia"){
                return redirect()->route('panitia-profile');
            } else {
                return redirect()->route('keuangan-profile');
            }
        }

        return back()->withErrors(['error' => $update->json('message')]);

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
