<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;

class EventController extends Controller
{
    private $apiUrl = 'http://localhost:3000/api';
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $response = Http::get($this->apiUrl . '/events');
        $events = $response->json();
        // dd($events);

        // Manual pagination
        $currentPage = request()->get('page', 1);
        $perPage = 5;
        $offset = ($currentPage - 1) * $perPage;
        $items = array_slice($events, $offset, $perPage);

        $paginatedEvents = new LengthAwarePaginator(
            $items,
            count($events),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );

        return view('panitia.event')->with('events', $paginatedEvents);
    }

    public function indexDetail(string $id){
        $response = Http::get($this->apiUrl . '/events/detail/'. $id);
        $event = $response->json();
        // dd($event);
        return view('panitia.eventDetail')->with('events', $event);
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
        $data = $request->all();
        // dd($data);
        if(!isset($data['poster'])){
            return redirect()->back()->withErrors(['poster' => 'Poster Event harus diupload'])->withInput();
        }
        
        $today = now()->setTimezone('Asia/Jakarta');
        $mulai = \Carbon\Carbon::parse($data['mulai_pendaftaran']);
        $batas = \Carbon\Carbon::parse($data['batas_pendaftaran']);

        if ($today->between($mulai, $batas)) {
            $data['status'] = 'Open';
        } else {
            $data['status'] = 'Closed';
        }
        
        // Cek jika ada kolom sessions
        if (isset($data['sessions'])) {
            $create = Http::attach('poster', $request->file('poster')->get(),$request->file('poster')->getClientOriginalName())->withHeaders([
            'Accept' => 'application/json',
            ])->post($this->apiUrl.'/events/add', [
                'title' => $data['title'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'mulai_pendaftaran' => $data['mulai_pendaftaran'],
                'batas_pendaftaran' => $data['batas_pendaftaran'],
                'lokasi' => $data['lokasi'],
                'speaker' => $data['speaker'],
                'deskripsi' => $data['deskripsi'],
                'biaya' => $data['biaya'],
                'kuota' => $data['kuota'],
                'status' => $data['status'],
                'sessions' => json_encode($data['sessions']),
                'id_panitia' => $data['id_panitia'],
            ]);
        } else {
            $create = Http::attach('poster', $request->file('poster')->get(),$request->file('poster')->getClientOriginalName())->withHeaders([
            'Accept' => 'application/json',
            ])->post($this->apiUrl.'/events/add', [
                'title' => $data['title'],
                'tanggal_mulai' => $data['tanggal_mulai'],
                'tanggal_selesai' => $data['tanggal_selesai'],
                'mulai_pendaftaran' => $data['mulai_pendaftaran'],
                'batas_pendaftaran' => $data['batas_pendaftaran'],
                'lokasi' => $data['lokasi'],
                'speaker' => $data['speaker'],
                'deskripsi' => $data['deskripsi'],
                'biaya' => $data['biaya'],
                'kuota' => $data['kuota'],
                'status' => $data['status'],
                'id_panitia' => $data['id_panitia'],
            ]);
        }
        


        if ($create->successful()){
            return redirect()->route('panitia-event')->with('success', 'Berhasil Menambahkan Event');
        } else {
            $errors = $create->json();
            dd($errors);
            return redirect()->back()->withErrors($errors)->withInput(); 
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
