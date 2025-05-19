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
            {{-- jika tidak ada event mendatang --}}
            {{-- <div class="flex flex-col items-center justify-center text-center py-20">
                <img src="https://cdn-icons-png.flaticon.com/512/2840/2840239.png" alt="Tiket Kosong"
                    class="w-32 h-32 mb-6 opacity-80" />
                <h2 class="text-xl font-bold">Belum Ada Tiket</h2>
                <p class="text-gray-500 mt-2">Tiket Anda untuk acara mendatang akan ditampilkan di sini.</p>
            </div> --}}
            {{-- jika ada event mendatang --}}
            <div class="border rounded-md overflow-hidden shadow-sm">

                <div class="flex flex-col md:flex-row items-start gap-4 p-4 bg-gray-100">
                    <!-- Thumbnail Tiket -->
                    <img src="{{ asset('img/fly-evnt.jpg') }}" alt="Tiket" class="w-40 h-40 object-cover border" />

                    <!-- Info Transaksi -->
                    <div class="flex flex-col w-full gap-10 h-full min-h-full">
                        <div>
                            <h2 class="font-semibold text-lg">
                                Avatar: The Legend of Aang – A Musical Journey / SIS Palembang Year-End Concert 2025
                            </h2>
                            <p class="flex items-center text-orange-500 mt-1">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                13 days to go
                            </p>
                        </div>
                        <div class="flex flex-col md:flex-row w-full items-start md:items-end gap-4">
                            <div class="flex-1 space-y-1">
                                <p><span class="font-bold">Tanggal :</span> <br>30 Mei 2025, 13:00 - 15:00 WIB</p>
                            </div>
                            <div class="flex-1 space-y-1">
                                <p><span class="font-bold">Lokasi:</span><br> JoshClub 52nd St.</p>
                            </div>
                            <!-- Tombol Detail -->
                            <div class="md:ml-6">
                                <a href="{{ route('event-detail') }}"
                                    class="bg-blue-100 text-blue-700 px-4 py-2 rounded-md font-medium hover:bg-blue-200">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- Content: Past Events -->
        <div id="content-past" class="tab-content hidden">
            {{-- jika tidak ada event yang sudah berlalu --}}
            {{-- <div class="flex flex-col items-center justify-center text-center py-20">
                <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="Tiket Berlalu"
                    class="w-32 h-32 mb-6 opacity-80" />
                <h2 class="text-xl font-bold">Tidak Ada Riwayat</h2>
                <p class="text-gray-500 mt-2">Tiket untuk acara yang telah berlalu akan ditampilkan di sini.</p>
            </div> --}}
            {{-- jika ada event yang sudah berlalu --}}
            <div class="border rounded-md overflow-hidden shadow-sm">

                <div class="flex flex-col md:flex-row items-start gap-4 p-4 bg-gray-100">
                    <!-- Thumbnail Tiket -->
                    <img src="{{ asset('img/fly-evnt.jpg') }}" alt="Tiket" class="w-40 h-40 object-cover border" />

                    <!-- Info Transaksi -->
                    <div class="flex flex-col w-full gap-10 h-full min-h-full">
                        <div>
                            <h2 class="font-semibold text-lg">
                                Avatar: The Legend of Aang – A Musical Journey / SIS Palembang Year-End Concert 2025
                            </h2>
                            <p class="flex items-center text-green-500 mt-1">
                                <svg class="w-4 h-4 mr-1 text-green-800 dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10S2 17.523 2 12Zm13.707-1.293a1 1 0 0 0-1.414-1.414L11 12.586l-1.793-1.793a1 1 0 0 0-1.414 1.414l2.5 2.5a1 1 0 0 0 1.414 0l4-4Z"
                                        clip-rule="evenodd" />
                                </svg>
                                30 days ago
                            </p>
                        </div>
                        <div class="flex flex-col md:flex-row w-full items-start md:items-end gap-4">
                            <div class="flex-1 space-y-1">
                                <p><span class="font-bold">Tanggal :</span> <br>17 April 2025, 13:00 - 15:00 WIB</p>
                            </div>
                            <div class="flex-1 space-y-1">
                                <p><span class="font-bold">Lokasi:</span><br> JoshClub 52nd St.</p>
                            </div>
                            <!-- Tombol Detail -->
                            <div class="md:ml-6">
                                <a href="{{ route('event-detail') }}"
                                    class="bg-blue-100 text-blue-700 px-4 py-2 rounded-md font-medium hover:bg-blue-200">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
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
