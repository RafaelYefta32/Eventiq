@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10 mt-10 mb-20">
        <h1 class="text-2xl font-bold mb-6">Event</h1>

        <!-- Tabs -->
        <div class="flex gap-6 text-lg font-medium border-b-2 border-gray-300 mb-8">
            <button id="tab-upcoming" class="tab-button pb-2 text-blue-600 border-b-2 border-blue-600"
                onclick="switchTab('upcoming')">
                Event Mendatang
            </button>
            <button id="tab-past" class="tab-button pb-2 text-gray-500 hover:text-blue-600" onclick="switchTab('past')">
                Event Berlalu
            </button>
        </div>

        <!-- Content: Upcoming Events -->
        <div id="content-upcoming" class="tab-content">
            @php
                $hasFutEvent = false;
                foreach ($datas as $data) {
                    if (
                        \Carbon\Carbon::now()
                            ->setTimezone('Asia/Jakarta')
                            ->lt(\Carbon\Carbon::parse($data['event']['tanggal_mulai']))
                    ) {
                        $hasFutEvent = true;
                        break;
                    }
                }
            @endphp
            @if ($hasFutEvent)
                {{-- jika ada event mendatang --}}
                <div class="border rounded-md overflow-hidden shadow-sm">
                    @foreach ($datas as $data)
                        @if (\Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->lt(\Carbon\Carbon::parse($data['event']['tanggal_mulai'])))
                            @php
                                $hasUmumSertif = ($data['event']['tipe'] ?? '') === 'Sertif Umum' && !empty($data['registration']['certificate']);
                                $hasSesiSertif = ($data['event']['tipe'] ?? '') !== 'Sertif Umum'
                                    && isset($data['registration']['registDetails'])
                                    && collect($data['registration']['registDetails'])->contains(fn($s) => !empty($s['certificate']));
                            @endphp
                            <div class="flex flex-col md:flex-row items-start gap-4 p-4 bg-gray-100">
                                <!-- Thumbnail Tiket -->
                                <img src="{{ \App\Support\MediaUrl::url('poster', $data['event']['poster']) }}" alt="Tiket"
                                    class="w-40 h-40 object-cover border" />

                                <!-- Info Transaksi -->
                                <div class="flex flex-col w-full gap-10 h-full min-h-full">
                                    <div>
                                        <h2 class="font-semibold text-lg">
                                            {{ $data['event']['title'] }}
                                        </h2>
                                        <p class="flex items-center text-orange-500 mt-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M12 8v4l3 3" />
                                                <circle cx="12" cy="12" r="10" />
                                            </svg>
                                            {{ intval(floor(\Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->diffInDays(\Carbon\Carbon::parse($data['event']['tanggal_mulai']), false))) }}
                                            days to go
                                        </p>
                                    </div>
                                    <div class="flex flex-col md:flex-row w-full items-start md:items-end gap-4">
                                        <div class="flex-1 space-y-1">
                                            <p><span class="font-bold">Tanggal :</span>
                                                <br>{{ \Carbon\Carbon::parse($data['event']['tanggal_mulai'])->translatedFormat('d F Y, H.i') }}
                                                WIB -
                                                {{ \Carbon\Carbon::parse($data['event']['tanggal_selesai'])->translatedFormat('d F Y, H.i') }}
                                                WIB
                                            </p>
                                        </div>
                                        <div class="flex-1 space-y-1">
                                            <p><span class="font-bold">Lokasi:</span><br> {{ $data['event']['lokasi'] }}</p>
                                        </div>

                                        <!-- Tombol Detail -->
                                        <div class="md:ml-6 flex flex-col md:flex-row gap-2 md:gap-4">
                                            @if ($hasUmumSertif)
                                                <a href="{{ \App\Support\MediaUrl::url('sertifikat', $data['registration']['certificate']) }}"
                                                    download
                                                    class="bg-emerald-100 text-emerald-700 px-3 py-2 rounded-md font-medium hover:bg-emerald-200 flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                    </svg>
                                                    Download Sertifikat
                                                </a>
                                            @elseif ($hasSesiSertif)
                                                <button type="button"
                                                    data-modal-target="sertif-upcoming-{{ $data['registration']['_id'] }}"
                                                    data-modal-toggle="sertif-upcoming-{{ $data['registration']['_id'] }}"
                                                    class="bg-emerald-100 text-emerald-700 px-3 py-2 rounded-md font-medium hover:bg-emerald-200 flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                    </svg>
                                                    Download Sertifikat
                                                </button>
                                            @endif
                                            <a href="{{ $data['registration']['qrcode'] }}" download
                                                class="bg-green-100 text-green-700 px-3 py-2 rounded-md font-medium hover:bg-green-200 flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                </svg>
                                                Download QR Code
                                            </a>
                                            <a href="{{ route('event-detail', ['id' => $data['event']['_id']]) }}"
                                                class="bg-blue-100 text-blue-700 px-4 py-2 rounded-md font-medium hover:bg-blue-200 w-full md:w-auto text-center">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                @if ($hasSesiSertif)
                                    <div id="sertif-upcoming-{{ $data['registration']['_id'] }}" tabindex="-1" aria-hidden="true"
                                        class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                                        <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                                            <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                                <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                                                    <h3 class="text-lg font-semibold text-gray-900 md:text-xl dark:text-white">
                                                        Pilih Sertifikat Sesi
                                                    </h3>
                                                    <button type="button"
                                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                                        data-modal-toggle="sertif-upcoming-{{ $data['registration']['_id'] }}">
                                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd"
                                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                                <div class="space-y-2">
                                                    @foreach ($data['registration']['registDetails'] as $session)
                                                        <div class="flex items-center justify-between gap-3">
                                                            <span class="text-sm font-medium text-gray-900 dark:text-gray-300">
                                                                {{ $session['eventDetail']['title'] }}
                                                                ({{ \Carbon\Carbon::parse($session['eventDetail']['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                                                WIB)
                                                            </span>
                                                            @if (!empty($session['certificate']))
                                                                <a href="{{ \App\Support\MediaUrl::url('sertifikat', $session['certificate']) }}"
                                                                    download
                                                                    class="bg-green-100 text-green-700 px-3 py-2 rounded-md font-medium hover:bg-green-200 flex items-center gap-2 text-sm shrink-0">
                                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                                        class="w-4 h-4" fill="none"
                                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                                        <path stroke-linecap="round"
                                                                            stroke-linejoin="round" stroke-width="2"
                                                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                                    </svg>
                                                                    Download Sertifikat
                                                                </a>
                                                            @else
                                                                <span class="text-xs font-medium text-gray-500 bg-gray-200 px-3 py-2 rounded-md shrink-0">
                                                                    Belum tersedia
                                                                </span>
                                                            @endif
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                <div class="flex flex-col items-center justify-center text-center py-20">
                    <img src="https://cdn-icons-png.flaticon.com/512/2840/2840239.png" alt="Tiket Kosong"
                        class="w-32 h-32 mb-6 opacity-80" />
                    <h2 class="text-xl font-bold">Belum Ada Event</h2>
                    <p class="text-gray-500 mt-2">Event mendatang akan ditampilkan di sini.</p>
                </div>
            @endif


        </div>

        <!-- Content: Past Events -->
        <div id="content-past" class="tab-content hidden">

            @php
                $hasPastEvent = false;
                foreach ($datas as $data) {
                    if (
                        \Carbon\Carbon::now()
                            ->setTimezone('Asia/Jakarta')
                            ->gt(\Carbon\Carbon::parse($data['event']['tanggal_selesai']))
                    ) {
                        $hasPastEvent = true;
                        break;
                    }
                }
            @endphp
            @if ($hasPastEvent)
                {{-- jika ada event yang sudah berlalu --}}

                <div class="border rounded-md overflow-hidden shadow-sm">
                    @foreach ($datas as $data)
                        @if (\Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->gt(\Carbon\Carbon::parse($data['event']['tanggal_selesai'])))
                            <div class="flex flex-col md:flex-row items-start gap-4 p-4 bg-gray-100">
                                <!-- Thumbnail Tiket -->
                                <img src="{{ \App\Support\MediaUrl::url('poster', $data['event']['poster']) }}" alt="Tiket"
                                    class="w-40 h-40 object-cover border" />

                                <!-- Info Transaksi -->
                                <div class="flex flex-col w-full gap-10 h-full min-h-full">
                                    <div>
                                        <h2 class="font-semibold text-lg">
                                            {{ $data['event']['title'] }}
                                        </h2>
                                        <p class="flex items-center text-orange-500 mt-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                                viewBox="0 0 24 24">
                                                <path d="M12 8v4l3 3" />
                                                <circle cx="12" cy="12" r="10" />
                                            </svg>
                                            {{ abs(intval(floor(\Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->diffInDays(\Carbon\Carbon::parse($data['event']['tanggal_selesai']), false)))) }}
                                            days a go
                                        </p>
                                    </div>
                                    <div class="flex flex-col md:flex-row w-full items-start md:items-end gap-4">
                                        <div class="flex-1 space-y-1">
                                            <p><span class="font-bold">Tanggal :</span>
                                                <br>{{ \Carbon\Carbon::parse($data['event']['tanggal_mulai'])->translatedFormat('d F Y, H.i') }}
                                                WIB -
                                                {{ \Carbon\Carbon::parse($data['event']['tanggal_selesai'])->translatedFormat('d F Y, H.i') }}
                                                WIB
                                            </p>
                                        </div>
                                        <div class="flex-1 space-y-1">
                                            <p><span class="font-bold">Lokasi:</span><br> {{ $data['event']['lokasi'] }}
                                            </p>
                                        </div>

                                        <!-- Tombol Detail -->
                                        <div class="md:ml-6 flex flex-col md:flex-row gap-2 md:gap-4">
                                            @if ($data['event']['tipe'] == 'Sertif Umum')
                                                @if (!empty($data['registration']['certificate']))
                                                    <a href="{{ \App\Support\MediaUrl::url('sertifikat', $data['registration']['certificate']) }}"
                                                        download
                                                        class="bg-green-100 text-green-700 px-3 py-2 rounded-md font-medium hover:bg-green-200 flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                        </svg>
                                                        Download Sertifikat
                                                    </a>
                                                @else
                                                    <span class="bg-gray-200 text-gray-500 px-3 py-2 rounded-md font-medium flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                        Sertifikat belum tersedia
                                                    </span>
                                                @endif
                                            @else
                                                <button data-modal-target="sertif{{ $data['registration']['_id'] }}"
                                                    data-modal-toggle="sertif{{ $data['registration']['_id'] }}"
                                                    class="bg-green-100 text-green-700 px-3 py-2 rounded-md font-medium hover:bg-green-200 flex items-center gap-2 text-sm w-full md:w-auto justify-center">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                    </svg>
                                                    Download Sertifikat
                                                </button>
                                            @endif
                                            <a href="{{ route('event-detail', ['id' => $data['event']['_id']]) }}"
                                                class="bg-blue-100 text-blue-700 px-4 py-2 rounded-md font-medium hover:bg-blue-200 w-full md:w-auto text-center">
                                                Lihat Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>

                                <!-- Scan modal -->
                                <div id="sertif{{ $data['registration']['_id'] }}" tabindex="-1" aria-hidden="true"
                                    class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                                    <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                                        <!-- Modal content -->
                                        <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                            <!-- Modal header -->
                                            <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                                                <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                                                    @if (isset($data['registration']['registDetails']) && count($data['registration']['registDetails']) > 0)
                                                        <h3 class="font-semibold ">
                                                            Pilih Sertifikat
                                                        </h3>
                                                    @endif
                                                </div>
                                                <div>
                                                    <button type="button"
                                                        class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                                        data-modal-toggle="sertif{{ $data['registration']['_id'] }}">
                                                        <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                                            viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                            <path fill-rule="evenodd"
                                                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                                clip-rule="evenodd"></path>
                                                        </svg>
                                                        <span class="sr-only">Close modal</span>
                                                    </button>
                                                </div>
                                            </div>

                                            @if (isset($data['registration']['registDetails']) && count($data['registration']['registDetails']) > 0)
                                                <fieldset>
                                                    <legend
                                                        class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">
                                                        Pilih Sertifikat Sesi
                                                    </legend>
                                                    <div class="space-y-2">
                                                        @foreach ($data['registration']['registDetails'] as $session)
                                                            <div class="flex items-center justify-between">
                                                                <div>
                                                                    <span
                                                                        class="text-sm font-medium text-gray-900 dark:text-gray-300">
                                                                        {{ $session['eventDetail']['title'] }}
                                                                        ({{ \Carbon\Carbon::parse($session['eventDetail']['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                                                        WIB)
                                                                    </span>
                                                                </div>
                                                                @if (!empty($session['certificate']))
                                                                    <a href="{{ \App\Support\MediaUrl::url('sertifikat', $session['certificate']) }}"
                                                                        download
                                                                        class="bg-green-100 text-green-700 px-3 py-2 rounded-md font-medium hover:bg-green-200 flex items-center gap-2 text-sm">
                                                                        <svg xmlns="http://www.w3.org/2000/svg"
                                                                            class="w-4 h-4" fill="none"
                                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5m0 0l5-5m-5 5V4" />
                                                                        </svg>
                                                                        Download Sertifikat
                                                                    </a>
                                                                @else
                                                                    <span class="text-xs font-medium text-gray-500 bg-gray-200 px-3 py-2 rounded-md">
                                                                        Belum tersedia
                                                                    </span>
                                                                @endif
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </fieldset>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
            @else
                {{-- jika tidak ada event yang sudah berlalu --}}
                <div class="flex flex-col items-center justify-center text-center py-20">
                    <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="Tiket Berlalu"
                        class="w-32 h-32 mb-6 opacity-80" />
                    <h2 class="text-xl font-bold">Tidak Ada Riwayat</h2>
                    <p class="text-gray-500 mt-2">Acara yang telah berlalu akan ditampilkan di sini.</p>
                </div>
            @endif

        </div>
    </div>
@endsection

@section('ExtraCSS')
    <style>
        .tab-button .active {
            @apply text-blue-600 border-b-2 border-blue-600;
        }

        .tab-button .inactive {
            @apply text-gray-500 hover:text-blue-600;
        }
    </style>
@endsection

@section('ExtraJS')
    <!-- JavaScript for Tab Switching -->
    <script>
        function switchTab(tab) {
            const tabUpcoming = document.getElementById('tab-upcoming');
            const tabPast = document.getElementById('tab-past');
            const contentUpcoming = document.getElementById('content-upcoming');
            const contentPast = document.getElementById('content-past');

            if (tab === 'upcoming') {
                tabUpcoming.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
                tabUpcoming.classList.remove('text-gray-500');
                tabPast.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
                tabPast.classList.add('text-gray-500');

                contentUpcoming.classList.remove('hidden');
                contentPast.classList.add('hidden');
            } else {
                tabPast.classList.add('text-blue-600', 'border-b-2', 'border-blue-600');
                tabPast.classList.remove('text-gray-500');
                tabUpcoming.classList.remove('text-blue-600', 'border-b-2', 'border-blue-600');
                tabUpcoming.classList.add('text-gray-500');

                contentPast.classList.remove('hidden');
                contentUpcoming.classList.add('hidden');
            }
        }
    </script>
@endsection
