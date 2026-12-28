@extends('layouts.app')

@section('content')
    <!-- Event Detail -->
    <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-6 mt-10">
        <div class="md:col-span-2">
            <div class="w-full aspect-[3/2] shadow-lg shadow-gray-500 rounded-lg overflow-hidden">
                <img src="{{ \App\Support\MediaUrl::url('poster', $events['poster']) }}"
                    class="rounded-lg w-full h-full object-cover" />
            </div>

            <section class="mt-6">
                <h2 class="text-3xl font-bold text-gray-800 mb-2">{{ $events['title'] }}</h2>
                <h2 class="text-xl font-semibold text-gray-600 mb-2">Deskripsi Event</h2>
                <p class="text-gray-700 text-justify" id="short-desc">
                    {{ Str::limit(strip_tags($events['deskripsi']), 150, '') }}
                    <span id="dots">...</span>
                    <span id="more"
                        class="hidden whitespace-pre-line">{{ mb_substr(strip_tags($events['deskripsi']), 150) }}</span>
                </p>
                <button onclick="toggleReadMore()" id="readMoreBtn" class="mt-2 text-blue-600 hover:underline">Tampilkan
                    Lebih Banyak</button>
            </section>
        </div>

        @php
            use Carbon\Carbon;

            $tanggalMulai = Carbon::parse($events['tanggal_mulai']);
            $tanggalSelesai = Carbon::parse($events['tanggal_selesai']);
            $pendaftaranMulai = Carbon::parse($events['mulai_pendaftaran']);
            $pendaftaranSelesai = Carbon::parse($events['batas_pendaftaran']);
        @endphp
        <!-- Sticky Info Sidebar -->
        <div class="space-y-4 md:sticky md:top-20 h-fit">
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-bold text-2xl">{{ $events['title'] }}</h3>
                <p class="text-sm text-gray-600 mt-1"><i
                        class="far fa-calendar-alt mr-1"></i>{{ $tanggalMulai->translatedFormat('d F Y, H.i') }} WIB -
                    {{ $tanggalSelesai->translatedFormat('d F Y, H.i') }} WIB
                </p>

                <p class="text-sm text-gray-600 mb-1"><i class="fas fa-map-marker-alt mr-1"></i>{{ $events['lokasi'] }}
                </p>

                <p class="text-sm text-gray-600 mb-1"><i class="fas fa-microphone mr-1"></i>{{ $events['speaker'] }}
                </p>

                <p class="text-sm text-gray-600 mb-1"><i class="fas fa-users mr-1"></i>{{ $events['maks_peserta'] }} Maks
                    Peserta
                </p>

                <p class="text-sm text-gray-600 mb-1"><i class="fas fa-clock mr-1"></i>Waktu Pendaftaran:
                    {{ $pendaftaranMulai->translatedFormat('d F Y, H.i') }} WIB -
                    {{ $pendaftaranSelesai->translatedFormat('d F Y, H.i') }} WIB
                </p>

                <p class="text-sm text-gray-800 mb-1">
                    {{ $events['tipe'] === 'Sertif Umum' ? 'Sertifikat Umum (Harus hadir Semua Sesi)' : 'Mendapatkan Sertifikat untuk setiap sesi' }}
                </p>

                <hr class="my-2">
                <p class="text-sm">Dibuat oleh <strong>{{ $panitia }}</strong></p>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between font-semibold">
                    <span>Harga</span>
                    <span>Rp{{ number_format($events['biaya'], 0, ',', '.') }}</span>
                </div>
                @if (!$jwt_user)
                    <button
                        class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold transition-colors"
                        data-modal-target="authModal" data-modal-toggle="authModal">Daftar
                        Sekarang</button>
                @else
                    <a href="{{ route('event-regist', ['id' => $events['_id']]) }}">
                        <button
                            class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold transition-colors">Daftar Event</button>
                    </a>
                @endif
            </div>

            {{-- <div class="bg-white rounded-lg shadow p-4">
                <h4 class="font-semibold mb-2">Media Sosial</h4>
                <div class="grid grid-cols-2 gap-2">
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-instagram"></i>Instagram</button>
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-tiktok"></i>Tiktok</button>
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-whatsapp"></i>Whatsapp</button>
                </div>
            </div> --}}

            @if (count($events['details']) > 0)
                <h2 class="text-lg font-semibold mb-2">Daftar Sesi
                </h2>
                <div class="rounded-lg  p-4">
                    <div class="flex flex-col gap-4">
                        @foreach ($events['details'] as $session)
                            <div class="border rounded-lg p-4 shadow-sm bg-white">
                                <h3 class="text-md font-semibold text-gray-800 mb-1">{{ $session['title'] }}</h3>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Waktu:</strong>
                                    {{ \Carbon\Carbon::parse($session['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                    WIB -
                                    {{ \Carbon\Carbon::parse($session['waktu_selesai'])->translatedFormat('d F Y, H.i') }}
                                    WIB
                                </p>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Speaker:</strong> {{ $session['speaker'] }}
                                </p>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Lokasi:</strong> {{ $session['lokasi'] }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <strong>Deskripsi:</strong> {{ $session['deskripsi'] }}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <strong>Registrasi Khusus:</strong>
                                    {{ !empty($session['require_regist']) ? 'Ya' : 'Tidak' }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @else
                <p class="text-sm text-gray-500">Event Tidak Memiliki Sesi Khusus.</p>
            @endif
        </div>

        <!-- Auth modal -->
        <div id="authModal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                <!-- Modal content -->
                <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <div class="flex justify-center items-center mb-4">
                        <h1 class="font-bold text-gray-700 text-xl">Login untuk mendaftar event</h1>
                        <button type="button"
                            class="text-gray-400 absolute right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-toggle="authModal">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>

                    <div
                        class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900 p-3 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-blue-500 dark:text-blue-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                                clip-rule="evenodd" />
                        </svg>

                        <span class="sr-only">Success</span>
                    </div>
                    <p class="mb-4 text-md font-semibold text-gray-700 dark:text-white">Silahkan Login atau Registrasi
                        Member terlebih dahulu untuk mendaftar event ini.</p>
                    <a href="{{ route('login') }}">

                        <button data-modal-toggle="successModal" type="button"
                            class="py-3 px-5 text-sm font-medium text-center text-white rounded-lg bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300">
                            Login
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('ExtraJS')
    <script>
        function toggleReadMore() {
            const moreText = document.getElementById("more");
            const dots = document.getElementById("dots");
            const btn = document.getElementById("readMoreBtn");

            if (moreText.classList.contains("hidden")) {
                moreText.classList.remove("hidden");
                dots.classList.add("hidden");
                btn.textContent = "Tampilkan Lebih Sedikit";
            } else {
                moreText.classList.add("hidden");
                dots.classList.remove("hidden");
                btn.textContent = "Tampilkan Lebih Banyak";
            }
        }
    </script>
@endsection
