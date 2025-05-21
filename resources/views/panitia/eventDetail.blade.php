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
                <img src="{{ asset('img/fly-evnt.jpg') }}" alt="Poster Event" class="w-full h-full object-cover">
            </div>

            <!-- Informasi Event -->
            <div class="p-6 md:w-2/3">
                <h2 class="text-2xl font-semibold text-gray-800 mb-2"><strong>Tech Future 2025</strong>: Inovasi Digital untuk Masa Depan</h2>
                <p class="text-gray-700 text-justify" id="short-desc">
                    Selamat datang di Tech Future 2025, sebuah seminar inspiratif yang menghadirkan para pakar teknologi, startup inovatif, dan pemimpin industri untuk berbagi wawasan seputar perkembangan dunia digital. Di era 
                    <span id="dots">...</span>
                    <span id="more" class="hidden">
                        transformasi teknologi yang terus berkembang pesat, seminar ini menjadi wadah bagi mahasiswa, profesional, dan pelaku industri untuk memperluas pengetahuan, membangun koneksi, serta menggali peluang di bidang teknologi.<br>
                        Dengan mengusung tema "Inovasi Digital untuk Masa Depan", seminar ini akan membahas tren teknologi terkini mulai dari kecerdasan buatan (AI), Internet of Things (IoT), pengembangan software, hingga keamanan siber dan teknologi ramah lingkungan. Peserta juga berkesempatan mengikuti sesi diskusi interaktif, workshop singkat, dan networking session yang mempertemukan berbagai komunitas teknologi dari seluruh Indonesia.
                    </span>
                </p>
                <button onclick="toggleReadMore()" id="readMoreBtn" class="mt-2 text-blue-600 hover:underline">Tampilkan
                    Lebih Banyak</button>

                <ul class="mb-4 space-y-1 text-sm text-gray-700">
                    <li><strong>Tanggal:</strong> 21 Juni 2025</li>
                    <li><strong>Waktu:</strong> 08.00 - 17.00 WIB</li>
                    <li><strong>Lokasi:</strong> Aula Utama Universitas ABC</li>
                    <li><strong>Narasumber:</strong> Dr. Andi Rahman, Ir. Sinta Dewi</li>
                    <li><strong>Biaya Registrasi:</strong> Rp50.000</li>
                    <li><strong>Kuota Maksimal:</strong> 200 Peserta</li>
                </ul>

                <!-- Aksi -->
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('panitia-event-edit') }}">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Edit Event</button>
                    </a>
                    <button class="bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">Upload
                        Sertifikat</button>
                    <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Scan Kehadiran</button>
                </div>
            </div>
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
