<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class EventRegistController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.backend.api_url');
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(string $id)
    {
        //
        $response = Http::get($this->apiUrl .'/events/regist/'.$id);

        if($response->successful()) {
            $event = $response->json();
            // dd($event);
            return view('Guest_Member.eventRegist')->with('event', $event);
        } else {
            // Handle error response
            return redirect()->back()->withErrors(['error' => 'Failed to fetch event details.']);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $id)
    {
        $data = $request->all();
        // dd($data);
        $user = session('jwt_user');

        // dd($data['sesi']);
        if(isset($data['sesi'])) {
            $response = Http::post($this->apiUrl .'/events/regist/'.$id, [
                'id_user' => $user['_id'],
                'sesi' => json_encode($data['sesi']),
            ]);
        } else {
            $response = Http::post($this->apiUrl .'/events/regist/'.$id, [
                'id_user' => $user['_id'],
            ]);
        }

        if ($response->successful()) {
            // dd($response->json());

            return redirect()->route('transaksi', ['search' => 'all'])->with('success', 'Registration successful!');
        } else {
            return redirect()->back()->withErrors(['error' => 'Registration failed.']);
        }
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

        $data = $request->all();
        // dd($request->file('payment_proof'));

        $update = Http::attach('bukti', $request->file('payment_proof')->get(),$request->file('payment_proof')->getClientOriginalName())->withHeaders([
                'Accept' => 'application/json',
        ])->post($this->apiUrl .'/events/registUpdate/'.$id);

        if($update->successful()){
            return redirect()->back()->with('success', $update->json()['message']);
        } else {
            return redirect()->back()->withErrors(['error' => $update->json()['error'] ?? 'Update failed']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
