@extends('layouts.app')

@section('content')
    <div class="bg-[#F4F6F8]">

        <section class="px-6 py-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-10 mt-20">Events</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                {{-- {{dd($events)}} --}}
                @if (empty($events) || count($events) === 0)
                    <!-- Jika tidak ada event -->
                    <div class="col-span-1 md:col-span-2 lg:col-span-3 flex flex-col items-center justify-center mt-8">
                        <img src="{{ asset('img/event_no.png') }}" alt="No Transaction"
                            class="mx-auto mb-2 w-40 h-40 object-contain" />
                        <p class="text-2xl font-black">Event tidak ditemukkan</p>
                        <p class="text-gray-500">Pencarian event Anda akan ditampilkan di sini.</p>
                    </div>
                @else
                    @foreach ($events as $event)
                        <!-- Card -->
                        <div class="bg-white rounded-lg shadow overflow-hidden border" data-aos="zoom-in-up">
                            <a href="{{ route('event-detail', ['id' => $event['_id']]) }}">
                                <img src="{{ \App\Support\MediaUrl::url('poster', $event['poster']) }}"
                                    class="w-full aspect-[4/3] object-contain" />
                                <div class="p-4">
                                    <h3 class="font-bold text-lg mb-1">{{ $event['title'] }}</h3>
                                    <p class="text-sm text-gray-600 mb-1">
                                        {{ \Carbon\Carbon::parse($event['tanggal_mulai'])->translatedFormat('d F Y') }}
                                        -
                                        {{ \Carbon\Carbon::parse($event['tanggal_selesai'])->translatedFormat('d F Y') }}
                                    </p>
                                    <p class="text-sm text-gray-500 mb-2">
                                        {{ \Illuminate\Support\Str::limit($event['deskripsi'], 100, '...') }}</p>
                                    <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                        <span>Harga tiket</span>
                                        <span class="text-black">Rp{{ number_format($event['biaya'], 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                @endif

            </div>

            {{-- {{ $events->links() }} --}}
        </section>
    </div>
@endsection
