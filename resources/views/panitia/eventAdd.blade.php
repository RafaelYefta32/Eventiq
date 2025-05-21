@extends('layouts.layout')

@section('content')
    <div class="flex-1 p-5">
        <!-- Header Kembali -->
        <div class="mb-6">
            <a href="{{ route('panitia-event') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Event</a>
        </div>
        
        <!-- Add Event Form -->
        <div class="bg-white rounded-lg shadow p-6 max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold mb-4">Tambah Event Baru</h2>
            <form class="space-y-4">
                <div>
                    <label class="block mb-1 font-medium">Nama Event</label>
                    <input type="text" class="w-full border rounded px-3 py-2" placeholder="Masukkan nama event">
                </div>
    
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Tanggal</label>
                        <input type="date" class="w-full border rounded px-3 py-2">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Waktu</label>
                        <input type="text" class="w-full border rounded px-3 py-2" placeholder="08.00 - 17.00 WIB">
                    </div>
                </div>
    
                <div>
                    <label class="block mb-1 font-medium">Lokasi</label>
                    <input type="text" class="w-full border rounded px-3 py-2" placeholder="Contoh: Aula Universitas XYZ">
                </div>
    
                <div>
                    <label class="block mb-1 font-medium">Narasumber</label>
                    <input type="text" class="w-full border rounded px-3 py-2"
                        placeholder="Contoh: Dr. John Doe, Ir. Jane Doe">
                </div>
    
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-1 font-medium">Biaya Registrasi</label>
                        <input type="number" class="w-full border rounded px-3 py-2" placeholder="Contoh: 50000">
                    </div>
                    <div>
                        <label class="block mb-1 font-medium">Kuota Maksimal</label>
                        <input type="number" class="w-full border rounded px-3 py-2" placeholder="Contoh: 200">
                    </div>
                </div>
    
                <div>
                    <label class="block mb-1 font-medium">Deskripsi Event</label>
                    <textarea class="w-full border rounded px-3 py-2" rows="4" placeholder="Tuliskan deskripsi singkat event..."></textarea>
                </div>
    
                <div>
                    <label class="block mb-1 font-medium">Poster Event</label>
                    <label for="poster"
                        class="flex items-center gap-3 px-4 py-2 bg-white border border-gray-300 rounded cursor-pointer hover:bg-gray-50 w-full">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M4 3a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V7.414a2 2 0 00-.586-1.414l-3.414-3.414A2 2 0 0012.586 2H4zm6 10a2 2 0 110-4 2 2 0 010 4z" />
                        </svg>
                        <span id="file-name">Pilih file</span>
                        <input id="poster" type="file" class="hidden" onchange="updateFileName(this)">
                    </label>
                </div>
    
                <div class="flex justify-end gap-4">
                    <a href="/event" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">Batal</a>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Tambah
                        Event</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@section('ExtraJS')
    <script>
        function updateFileName(input) {
            const fileName = input.files.length > 0 ? input.files[0].name : "Pilih file";
            document.getElementById("file-name").innerText = fileName;
        }
    </script>
@endsection
