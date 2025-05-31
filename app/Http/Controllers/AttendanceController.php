<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AttendanceController extends Controller
{
    private $apiUrl = 'http://localhost:3000/api';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        // dd($request->all());
        $data = $request->all();
        // dd($data);
        return view('panitia.scan')->with('data', $data);
        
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
        // dd($request->all());
        try {
            $qrData = json_decode($request->input('qr_code'), true);  // decode JSON string jadi array
            $datas = json_decode($request->input('datas'), true);
            // dd($datas, $qrData);
            // Validasi
            if (!isset($qrData['registration_id'])) {
                return response()->json(['error' => 'Invalid QR data'], 400);
            }

            if($datas['id'] == $qrData['event_id']){
                // Pastikan semua key yang dibutuhkan ada, jika tidak, beri nilai default atau error
                $store = Http::post($this->apiUrl.'/attendance/scan', [
                    'tipe' => $datas['tipe'],
                    'id' => $datas['id'],   // id event
                    'id2' => $datas['id2'] ?? null, // id event detail
                    'id_regist' => $qrData['registration_id'],
                    'id_user' => $qrData['user_id'],
                    'id_event' => $qrData['event_id'],
                    'title' => $datas['title'],
                    'title_sesi' => $datas['title_sesi'] ?? null,
                ]);
                
    
                if($store->successful()){
                    // Set session flash message for success
                    session()->flash('success', "Berhasil Melakukan Scan");
                    // Return view with data
                    return view('panitia.scan')->with('data', $datas);
                } else {
                    session()->flash('scan_error', $store->json()["message"]);
                    // Return view with data
                    return view('panitia.scan')->with('data', $datas);
                }
            } else {
                // session()->flash('scan_error', "QR Code tidak valid");
                    // Return view with data
                return view('panitia.scan')->with('data', $datas);
            }

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
