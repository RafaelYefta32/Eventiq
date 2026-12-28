<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Pagination\LengthAwarePaginator;
use MongoDB\Builder\Search;

class EventController extends Controller
{
    private $apiUrl;

    public function __construct()
    {
        $this->apiUrl = config('services.backend.api_url');
    }
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        //
        $search = $request->input('search');
        if (empty($search)) {
            $search = "all";
        }

        $user = session('jwt_user');
        $events = [];
        try {
            $response = Http::timeout(10)->post($this->apiUrl . '/events/'. $search, [
                'id' => $user['_id'] ?? null,
                'role' => $user['role'] ?? null
            ]);
            if ($response->successful() && is_array($response->json())) {
                $events = $response->json();
            } else {
                error_log('EVENTIQ_API_ERR index: url=' . $this->apiUrl . '/events/' . $search . ' status=' . $response->status());
            }
        } catch (\Throwable $e) {
            error_log('EVENTIQ_API_EXC index: url=' . $this->apiUrl . '/events/' . $search . ' msg=' . $e->getMessage());
        }

        // Manual pagination
        $currentPage = request()->get('page', 1);
        $perPage = 9;
        $offset = ($currentPage - 1) * $perPage;
        $items = array_slice($events, $offset, $perPage);

        $paginatedEvents = new LengthAwarePaginator(
            $items,
            count($events),
            $perPage,
            $currentPage,
            ['path' => request()->url(), 'query' => request()->query()]
        );
        // dd($paginatedEvents);
        if(!$user || ($user && $user['role'] == 'Member')){
            return view('Guest_Member.home')->with('events', $paginatedEvents);
        } else if($user && $user['role'] == 'Panitia'){
            return view('panitia.event')->with('events', $paginatedEvents);
        } 
    }

    public function indexDetail(string $id){
        $response = Http::get($this->apiUrl . '/events/detail/'. $id);
        $event = $response->json()['event'];
        $panitia = $response->json()['panitia'];
        $registered = $response->json()['registered'];

        // dd($event);

        $user = session('jwt_user');
        if(!$user || ($user && $user['role'] == 'Member')){
            return view('Guest_Member.eventDetail')->with('events', $event)->with('panitia', $panitia);
        } else if($user && $user['role'] == 'Panitia'){
            // dd($registered);
            return view('panitia.eventDetail')->with('events', $event)->with('panitia', $panitia)->with('regists', $registered);
        } 
    }

    public function indexMember(){
        $user = session('jwt_user');
        $id = $user['_id'];
        $index = Http::get($this->apiUrl. '/myEvent/' .$id);

        if($index->successful()){
            $datas = $index->json();
            // dd($datas);
            return view('Guest_Member.myEvent')->with('datas', $datas);
        } else {
            $datas = $index->json();
            return redirect()->back()->withErrors(['error' => $datas['message']]);
        }
    }

    public function indexEvent(Request $request, string $search)
    {
        
        if ($search == 'all'){
            $events = [];
            try {
                $response = Http::timeout(10)->post($this->apiUrl . '/events/' . $search);
                if ($response->successful() && is_array($response->json())) {
                    $events = $response->json();
                } else {
                    error_log('EVENTIQ_API_ERR indexEvent: url=' . $this->apiUrl . '/events/' . $search . ' status=' . $response->status());
                }
            } catch (\Throwable $e) {
                error_log('EVENTIQ_API_EXC indexEvent: url=' . $this->apiUrl . '/events/' . $search . ' msg=' . $e->getMessage());
            }

            // Manual pagination
            $currentPage = request()->get('page', 1);
            $perPage = 9;
            $offset = ($currentPage - 1) * $perPage;
            $items = array_slice($events, $offset, $perPage);

            $paginatedEvents = new LengthAwarePaginator(
                $items,
                count($events),
                $perPage,
                $currentPage,
                ['path' => request()->url(), 'query' => request()->query()]
            );

            $user = session('jwt_user');
            if(!$user || ($user && $user['role'] == 'Member')){
                return view('Guest_Member.events')->with('events', $paginatedEvents);
            }
        } else {
            // dd($search, $request->input('search'));
            $response = Http::withToken(session('jwt_token'))->post($this->apiUrl . '/events/' . $request->input('search'));
            $events = $response->json();
            // dd($events);

            $user = session('jwt_user');
            if(!$user || ($user && $user['role'] == 'Member')){
                return view('Guest_Member.events')->with('events', $events);
            }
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
        
        $data = $request->all();
        // dd($data);
        if(!isset($data['poster'])){
            return redirect()->back()->withErrors(['poster' => 'Poster Event harus diupload'])->withInput();
        }

        if(!isset($data['tipe'])) {
            $data['tipe'] = 'Sertif Biasa';
        }

        // dd($data);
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
            ])->post($this->apiUrl.'/eventsAdd', [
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
                'tipe' => $data['tipe'],
                'sessions' => json_encode($data['sessions']),
                'id_panitia' => $data['id_panitia'],
            ]);
        } else {
            $create = Http::attach('poster', $request->file('poster')->get(),$request->file('poster')->getClientOriginalName())->withHeaders([
            'Accept' => 'application/json',
            ])->post($this->apiUrl.'/eventsAdd', [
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
                'tipe' => $data['tipe'],
                'id_panitia' => $data['id_panitia'],
            ]);
        }

        if ($create->successful()){
            return redirect()->route('panitia-event')->with('success', 'Berhasil Menambahkan Event');
        } else {
            $errors = $create->json();
            // dd($errors);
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
        $response = Http::get($this->apiUrl . '/events/detail/'. $id);
        $event = $response->json()['event'];
        // dd($event);

        return view('panitia.eventEdit')->with('event', $event);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        // dd($request->all());

        $data = $request->all();
        // dd($data);
        // if(!isset($data['poster'])){
        //     return redirect()->back()->withErrors(['poster' => 'Poster Event harus diupload'])->withInput();
        // }
        
        $today = now()->setTimezone('Asia/Jakarta');
        $mulai = \Carbon\Carbon::parse($data['mulai_pendaftaran']);
        $batas = \Carbon\Carbon::parse($data['batas_pendaftaran']);

        if (isset($data['sessions'])) {
            if (isset($data['poster'])){
                $update = Http::attach('poster', $request->file('poster')->get(),$request->file('poster')->getClientOriginalName())->withHeaders([
                'Accept' => 'application/json',
                ])->post($this->apiUrl.'/events/update/'.$id, [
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
                    'tipe' => $data['tipe'],
                    'sessions' => json_encode($data['sessions']),
                    'id_panitia' => $data['id_panitia'],
                ]);
            } else {
                $update = Http::withHeaders([
                'Accept' => 'application/json',
                ])->post($this->apiUrl.'/events/update/'.$id, [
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
                    'tipe' => $data['tipe'],
                    'sessions' => json_encode($data['sessions']),
                    'id_panitia' => $data['id_panitia'],
                ]);
            }
        } else {
            if (isset($data['poster'])){
                $update = Http::attach('poster', $request->file('poster')->get(),$request->file('poster')->getClientOriginalName())->withHeaders([
                'Accept' => 'application/json',
                ])->post($this->apiUrl.'/events/update/'.$id, [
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
                    'tipe' => $data['tipe'],
                    'id_panitia' => $data['id_panitia'],
                ]);
            } else {
                $update = Http::withHeaders([
                'Accept' => 'application/json',
                ])->post($this->apiUrl.'/events/update/'.$id, [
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
                    'tipe' => $data['tipe'],
                    'id_panitia' => $data['id_panitia'],
                ]);
            }
        }

        if ($update->successful()){
            return redirect()->route('panitia-event')->with('success', 'Berhasil Mengupdate Event');
        } else {
            $errors = $update->json();
            // dd($errors);
            return redirect()->back()->withErrors($errors)->withInput(); 
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,string $id)
    {
        //
        $type = request()->input('type');

        // dd($request->all(), $type, $id);

        if($type == 'event'){
            $response = Http::delete($this->apiUrl . '/events/delete/' . $id);
            $delete = $response->json();
        } else {
            $response = Http::delete($this->apiUrl . '/events/deleteDetail/' . $id);
            $delete = $response->json();
        }

        if($response->successful()){
            if($type == 'event'){
                return redirect()->route('panitia-event')->with('success', $delete['message']);
            } 
            return redirect()->back()->with('success', $delete['message']);
        } else {
            if($type == 'event'){
                return redirect()->route('panitia-event')->withErrors($delete)->withInput();
            }
            return redirect()->back()->withErrors($delete)->withInput();
        }
    }

    public function destroyDetail(string $id)
    {
        //
        
    }
}
