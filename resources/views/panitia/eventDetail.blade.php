@extends('layouts.layout')

@section('content')
    <main class="flex-1 overflow-y-auto p-6">
        <!-- Header Kembali -->
        <div class="mb-6">
            <a href="{{ route('panitia-event') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Event</a>
        </div>

        <!-- Detail Card -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden md:flex">
            <!-- Poster -->
            <div class="md:w-1/3">
                <img src="{{ asset('/storage/poster/' . $events['poster']) }}" alt="Poster Event"
                    class="w-full h-full object-cover">
            </div>

            <!-- Informasi Event -->
            <div class="p-6 md:w-2/3">
                <h2 class="text-3xl font-semibold text-gray-800 mb-2">{{ $events['title'] }}</h2>
                <p class="text-gray-700 text-justify" id="short-desc">
                    {{ Str::limit(strip_tags($events['deskripsi']), 150, '') }}
                    <span id="dots">...</span>
                    <span id="more"
                        class="hidden whitespace-pre-line">{{ mb_substr(strip_tags($events['deskripsi']), 150) }}</span>
                </p>
                <button onclick="toggleReadMore()" id="readMoreBtn" class="mt-2 text-blue-600 hover:underline">Tampilkan
                    Lebih Banyak</button>

                {{-- <ul class="mb-4 space-y-1 text-sm text-gray-700">
                    <li><strong>Tanggal:</strong> 21 Juni 2025 - 24 Juni 2025</li>
                    <li><strong>Waktu:</strong> 08.00 - 17.00 WIB</li>
                    <li><strong>Waktu Pendaftaran:</strong> 08.00 - 17.00 WIB</li>
                    <li><strong>Lokasi:</strong> Aula Utama Universitas ABC</li>
                    <li><strong>Narasumber:</strong> Dr. Andi Rahman, Ir. Sinta Dewi</li>
                    <li><strong>Biaya Registrasi:</strong> Rp50.000</li>
                    <li><strong>Kuota Maksimal:</strong> 200 Peserta</li>
                </ul> --}}
                @php
                    use Carbon\Carbon;

                    $tanggalMulai = Carbon::parse($events['tanggal_mulai']);
                    $tanggalSelesai = Carbon::parse($events['tanggal_selesai']);
                    $pendaftaranMulai = Carbon::parse($events['mulai_pendaftaran']);
                    $pendaftaranSelesai = Carbon::parse($events['batas_pendaftaran']);
                @endphp

                <ul class="mb-4 space-y-1 text-sm text-gray-700">
                    <li>
                        <strong>Tanggal:</strong>
                        {{ $tanggalMulai->translatedFormat('d F Y, H.i') }} WIB -
                        {{ $tanggalSelesai->translatedFormat('d F Y, H.i') }} WIB
                    </li>
                    <li>
                        <strong>Waktu Pendaftaran:</strong>
                        {{ $pendaftaranMulai->translatedFormat('d F Y, H.i') }} WIB -
                        {{ $pendaftaranSelesai->translatedFormat('d F Y, H.i') }} WIB
                    </li>
                    <li>
                        <strong>Lokasi:</strong> {{ $events['lokasi'] }}
                    </li>
                    <li>
                        <strong>Narasumber:</strong> {{ $events['speaker'] }}
                    </li>
                    <li>
                        <strong>Biaya Registrasi:</strong> Rp{{ number_format($events['biaya'], 0, ',', '.') }}
                    </li>
                    <li>
                        <strong>Kuota Maksimal:</strong> {{ $events['maks_peserta'] }} Peserta
                    </li>
                    <li>
                        <strong>Dibuat oleh:</strong> {{ $panitia }}
                    </li>
                    <li>
                        <strong>Tipe:</strong>
                        {{ $events['tipe'] === 'Sertif Umum' ? 'Sertifikat Umum (Harus hadir Semua Sesi)' : 'Sertifikat untuk setiap sesi' }}
                    </li>
                </ul>

                <!-- Aksi -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('panitia-event-edit', ['id' => $events['_id']]) }}">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit Event</button>
                    </a>

                    {{-- attendance --}}
                    @if ((count($events['details']) > 0) && ($events['tipe'] == "Sertif Per Sesi"))
                        <button class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700"
                            data-modal-target="attendModal" data-modal-toggle="attendModal">Attendance</button>
                    @else
                        <form action="{{ route('panitia-attendance') }}" method="POST">
                            @csrf
                            <input type="text" name="tipe" value="Event" hidden>
                            <input type="text" name="id" value="{{ $events['_id'] }}" hidden>
                            <input type="text" name="title" value="{{ $events['title'] }}" hidden>

                            <button type="submit"
                                class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Attendance</button>
                        </form>
                    @endif

                    {{-- scan --}}
                    @if (\Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->lt(\Carbon\Carbon::parse($events['tanggal_mulai'])))
                        @if (count($events['details']) > 0)
                            <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                                data-modal-target="scanModal" data-modal-toggle="scanModal">Scan
                                Kehadiran</button>
                        @else
                            <form action="{{ route('panitia-scan') }}" method="POST">
                                @csrf
                                <input type="text" name="tipe" value="Event" hidden>
                                <input type="text" name="id" value="{{ $events['_id'] }}" hidden>
                                <input type="text" name="title" value="{{ $events['title'] }}" hidden>

                                <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                                    type="submit">Scan
                                    Kehadiran</button>
                            </form>
                        @endif
                    @else
                        <button class="bg-gray-400 text-white px-4 py-2 rounded cursor-not-allowed opacity-60" disabled>
                            Scan Kehadiran
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Scan modal -->
        <div id="scanModal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                        <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                            @if (count($events['details']) > 0)
                                <h3 class="font-semibold ">
                                    Pilih Sesi
                                </h3>
                            @else
                                <h3 class="font-semibold ">
                                    Scan Kehadiran
                                </h3>
                            @endif
                        </div>
                        <div>
                            <button type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                data-modal-toggle="scanModal">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                    </div>
                    @if (count($events['details']) > 0)
                        <form action="{{ route('panitia-scan') }}" method="POST">
                            @csrf
                            <fieldset>
                                <legend class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Pilih Sesi
                                    untuk Scan Kehadiran</legend>
                                <div class="space-y-2">
                                    @foreach ($events['details'] as $session)
                                        <div class="flex items-center">
                                            <input id="session-{{ $loop->index }}" name="id2" type="radio"
                                                value="{{ $session['_id'] }}"
                                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                                            <label for="session-{{ $loop->index }}"
                                                class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                {{ $session['title'] }}
                                                ({{ \Carbon\Carbon::parse($session['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                                WIB)
                                            </label>
                                        </div>
                                        <input type="text" name="tipe" value="Sesi" hidden>
                                        <input type="text" name="id" value="{{ $events['_id'] }}" hidden>
                                        <input type="text" name="title" value="{{ $events['title'] }}" hidden>
                                        <input type="text" name="title_sesi" value="{{ $session['title'] }}" hidden>
                                    @endforeach
                                </div>
                            </fieldset>
                            <div class="flex justify-end gap-2 mt-6">
                                <div class="flex items-center space-x-3 sm:space-x-4">
                                    <button type="submit"
                                        class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                        <svg class="mr-1 -ml-1 w-5 h-5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                                d="M4 18V8a1 1 0 0 1 1-1h1.5l1.707-1.707A1 1 0 0 1 8.914 5h6.172a1 1 0 0 1 .707.293L17.5 7H19a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        Scan
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <!-- Attend modal -->
        <div id="attendModal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                <!-- Modal content -->
                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <!-- Modal header -->
                    <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                        <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                            @if (count($events['details']) > 0)
                                <h3 class="font-semibold ">
                                    Pilih Sesi
                                </h3>
                            @else
                                <h3 class="font-semibold ">
                                    Scan Kehadiran
                                </h3>
                            @endif
                        </div>
                        <div>
                            <button type="button"
                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                data-modal-toggle="attendModal">
                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span class="sr-only">Close modal</span>
                            </button>
                        </div>
                    </div>
                    @if (count($events['details']) > 0)
                        <form action="{{ route('panitia-attendance') }}" method="POST">
                            @csrf
                            <fieldset>
                                <legend class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Pilih Sesi
                                    untuk Scan Kehadiran</legend>
                                <div class="space-y-2">
                                    @foreach ($events['details'] as $session)
                                        <div class="flex items-center">
                                            <input id="session-{{ $loop->index }}" name="id2" type="radio"
                                                value="{{ $session['_id'] }}"
                                                class="w-4 h-4 text-blue-600 border-gray-300 focus:ring-blue-500" required>
                                            <label for="session-{{ $loop->index }}"
                                                class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                                                {{ $session['title'] }}
                                                ({{ \Carbon\Carbon::parse($session['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                                WIB)
                                            </label>
                                        </div>
                                        <input type="text" name="tipe" value="Sesi" hidden>
                                        <input type="text" name="id" value="{{ $events['_id'] }}" hidden>
                                        <input type="text" name="title" value="{{ $events['title'] }}" hidden>
                                        <input type="text" name="title_sesi" value="{{ $session['title'] }}" hidden>
                                    @endforeach
                                </div>
                            </fieldset>
                            <div class="flex justify-end gap-2 mt-6">
                                <div class="flex items-center space-x-3 sm:space-x-4">
                                    <button type="submit"
                                        class="text-white inline-flex items-center bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
                                        <svg class="mr-1 -ml-1 w-5 h-5" aria-hidden="true"
                                            xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                            fill="none" viewBox="0 0 24 24">
                                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                                d="M4 18V8a1 1 0 0 1 1-1h1.5l1.707-1.707A1 1 0 0 1 8.914 5h6.172a1 1 0 0 1 .707.293L17.5 7H19a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1Z" />
                                            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        </svg>
                                        Scan
                                    </button>
                                </div>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="mt-6">
            <h2 class="text-lg font-semibold mb-2">Daftar Sesi</h2>

            @if (count($events['details']) > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach ($events['details'] as $session)
                        <div class="border rounded-lg p-4 shadow-sm bg-white">
                            <h3 class="text-md font-semibold text-gray-800 mb-1">{{ $session['title'] }}</h3>
                            <p class="text-sm text-gray-600 mb-1">
                                <strong>Waktu:</strong>
                                {{ \Carbon\Carbon::parse($session['waktu_mulai'])->translatedFormat('d F Y, H.i') }} WIB -
                                {{ \Carbon\Carbon::parse($session['waktu_selesai'])->translatedFormat('d F Y, H.i') }} WIB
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
                                {{ $session['require_regist'] ? 'Ya' : 'Tidak' }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">Belum ada sesi yang ditambahkan untuk acara ini.</p>
            @endif
        </div>

        <!-- Daftar Peserta -->
        <div class="mt-10 bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold mb-4">Peserta Terdaftar</h3>
            <table class="w-full table-auto text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 text-left">#</th>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Email</th>
                        <th class="p-2 text-left">Status Bayar</th>
                        <th class="p-2 text-left">Tanggal Registrasi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($regists as $index => $regist)
                        <tr class="border-b">
                            <td class="p-2">{{ $index + 1 }}</td>
                            <td class="p-2">{{ $regist['user']['name'] }}</td>
                            <td class="p-2">{{ $regist['user']['email'] }}</td>
                            <td
                                class="p-2 {{ $regist['registration']['payment_status'] === 'Approved' ? 'text-green-600' : 'text-red-600' }}">
                                {{ $regist['registration']['payment_status'] }}
                            </td>
                            <td class="p-2">
                                {{ \Carbon\Carbon::parse($regist['registration']['regist_date']) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>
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
