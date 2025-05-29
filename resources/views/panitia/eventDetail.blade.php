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
                <img src="{{ asset('/storage/poster/'.$events['poster']) }}" alt="Poster Event" class="w-full h-full object-cover">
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
                        <strong>Tipe:</strong> {{ $events['tipe'] === 'Sertif Umum' ? 'Sertifikat Umum (Harus hadir Semua Sesi)' : 'Sertifikat untuk setiap sesi' }} 
                    </li>
                </ul>

                <!-- Aksi -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('panitia-event-edit', ['id' => $events['_id']]) }}">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit Event</button>
                    </a>
                    <button class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Upload
                        Sertifikat</button>
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Scan Kehadiran</button>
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
                        <th class="p-2 text-left">Status Hadir</th>
                    </tr>
                </thead>
                <tbody>
                    <tr class="border-b">
                        <td class="p-2">1</td>
                        <td class="p-2">Rina Marlina</td>
                        <td class="p-2">rina@email.com</td>
                        <td class="p-2 text-green-600">Lunas</td>
                        <td class="p-2 text-green-600">Hadir</td>
                    </tr>
                    <tr class="border-b">
                        <td class="p-2">2</td>
                        <td class="p-2">Fajar Ramadhan</td>
                        <td class="p-2">fajar@email.com</td>
                        <td class="p-2 text-yellow-600">Belum Bayar</td>
                        <td class="p-2 text-gray-500">Belum Hadir</td>
                    </tr>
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
