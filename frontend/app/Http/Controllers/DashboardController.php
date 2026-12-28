<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DashboardController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.backend.api_url');
    }
    /**
     * Display a listing of the resource.
     */
    public function indexAdmin()
    {
        //
        $index = Http::get($this->apiUrl . '/admin/dashboard');

        if($index->successful()){
            // dd($index->json());
            $data = $index->json();
            return view('admin.dashboard')->with('data', $data);
        } else {
            return view('admin.dashboard')->withErrors(['errors' => $index->json()['message']]);
        }
    }

    public function indexPanitia()
    {
        //
        $user = session('jwt_user');
        // dd($user['_id']);
        $index = Http::post($this->apiUrl . '/panitia/dashboard', [
            'id_panit' => $user['_id'],
        ]);
        
        if($index->successful()){
            $data = $index->json();
            // dd($data);
            return view('panitia.dashboard', [
                'totalEvents'        => $data['totalEvents'],
                'totalParticipants'  => $data['totalParticipants'],
                'recentEvents'       => $data['recentEvents'],
                'totalEventJan' => $data['monthlyEventCounts'][0],
                'totalEventFeb' => $data['monthlyEventCounts'][1],
                'totalEventMar' => $data['monthlyEventCounts'][2],
                'totalEventApr' => $data['monthlyEventCounts'][3],
                'totalEventMay' => $data['monthlyEventCounts'][4],
                'totalEventJun' => $data['monthlyEventCounts'][5],
                'totalEventJul' => $data['monthlyEventCounts'][6],
                'totalEventAug' => $data['monthlyEventCounts'][7],
                'totalEventSep' => $data['monthlyEventCounts'][8],
                'totalEventOkt' => $data['monthlyEventCounts'][9],
                'totalEventNov' => $data['monthlyEventCounts'][10],
                'totalEventDes' => $data['monthlyEventCounts'][11],
            ]);
        } else {
            return redirect()->back()->withErrors(['errors' => "Tidak dapat mengambil data"]);
        }


        
    }

    public function indexKeuangan(){
        $index = Http::get($this->apiUrl . '/keuangan/dashboard');

        if($index->successful()){
            $data = $index->json();
            // dd($data);
            return view('keuangan.dashboard', [
                'totalEvents'        => $data['totalEvent'],
                'totalPemasukkan'  => $data['totalPemasukkan'],
                'monthlyRevenue' => $data['monthlyRevenue'],
            ]);
        } else {
            return redirect()->back()->withErrors(['errors' => "Tidak dapat mengambil data"]);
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
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
