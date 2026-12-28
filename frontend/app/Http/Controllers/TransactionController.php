<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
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
        
        $user = session('jwt_user');
        
        if($search != "all"){
            $search = $request->input('search');
        }
        // dd($search);

        $response = Http::post($this->apiUrl . '/transactions/' . $search, [
            'id_user' => $user['_id'],
        ]);


        if ($response->successful()) {
            $datas = $response->json()['data']['registered'];
            // dd($response->json());
            return view('Guest_Member.transaksi')->with('datas', $datas);
        } else {
            return redirect()->back()->withErrors(['error' => $response->json()['error'] ?? 'Failed to fetch transactions']);
        }
    }

    public function indexDetail(string $id)
    {
        
        $user = session('jwt_user');
        // dd($user['_id']);
        $response = Http::post($this->apiUrl . '/transactions/detail/'.$id, [
            'id_user' => $user['_id'],
        ]);


        if ($response->successful()) {      
            $json = $response->json();
            $datas = $json['data'][0] ?? null;
            $token = $json['transaction']['token'] ?? null;

            return view('Guest_Member.detailTransaksi')->with('data', $datas)->with('user', $user)->with('token', $token);
        } else {
            return redirect()->back()->withErrors(['error' => $response->json()['error'] ?? 'Failed to fetch transactions']);
        }
    }

    public function indexPayment()
    {
        // $user = session('jwt_user');
        // dd($user['_id']);

        $response = Http::get($this->apiUrl . '/payments');

        if ($response->successful()) {
            $datas = $response->json()['regists'];
            // dd($datas);
            return view('keuangan.payment')->with('datas', $datas);
        } else {
            return redirect()->back()->withErrors(['error' => $response->json()['error'] ?? 'Failed to fetch payment details']);
        }
    }

    public function payment(string $id)
    {
        $user = session('jwt_user');
        // dd($user);
        $response = Http::post($this->apiUrl . '/transactions/payment/'.$id, [
            'user' => $user,
        ]);

        if ($response->successful()) {
            $token = $response->json()['token'];
            // dd($token);
            return view('Guest_Member.transaksi')->with('success', $response->json()['message'])->with('token', $token);
        } else {
            return redirect()->back()->withErrors(['error' => $response->json()['error'] ?? 'Payment failed']);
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
        // dd($data['value']);
        $update = Http::put($this->apiUrl . '/payments/update/'. $id, [
            'status' => $data['value'],
        ]);

        if ($update->successful()){
            // dd("amann");
            return redirect()->back()->with('success', $update->json()['message']);
        } else {
            return redirect()->back()->withErrors('error', $update->json()['message']);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
        // dd($id);
        $delete = Http::delete($this->apiUrl . '/transactions/delete/'.$id);

        if($delete->successful()){
            return redirect()->route('transaksi', ['search' => 'all'])->with('success', $delete->json()['message']);
        } else {
            return redirect()->back()->withErrors(['error' => $delete->json()['error']]);
        }
    }
}
