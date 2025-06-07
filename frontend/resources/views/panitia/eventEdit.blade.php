@extends('layouts.layout')

@section('content')
    <!-- Main Content -->
    <div class="flex-1 p-5">
        <!-- Header Kembali -->
        <div class="mb-6">
            <a href="{{ route('panitia-event') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Daftar Event</a>
        </div>
        {{-- {{dd($event)}} --}}
        @php
            $today = now()->setTimezone('Asia/Jakarta');
            $mulai = \Carbon\Carbon::parse($event['mulai_pendaftaran']);
            $batas = \Carbon\Carbon::parse($event['batas_pendaftaran']);
        @endphp

        <!-- Edit Event Form -->
        <div class="bg-white rounded-lg shadow p-6 max-w-3xl mx-auto">
            <h2 class="text-2xl font-bold mb-4">Tambah Event Baru</h2>
            <form class="space-y-4" action="{{ route('panitia-event-edit', ['id' => $event['_id']]) }}"
                enctype="multipart/form-data" method="POST">
                @csrf
                @method('PUT')
                <div>
                    <label for="title" class="block mb-1 font-medium">Judul Event</label>
                    <input type="text" id="title" name="title" class="w-full border rounded px-3 py-2" required
                        placeholder="Masukkan judul event" value="{{ $event['title'] }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="tanggal_mulai" class="block mb-1 font-medium">Tanggal Mulai</label>
                        <input type="datetime-local" id="tanggal_mulai" name="tanggal_mulai" required
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('tanggal_mulai', isset($event['tanggal_mulai']) ? \Carbon\Carbon::parse($event['tanggal_mulai'])->format('Y-m-d\TH:i') : '') }}">
                    </div>
                    <div>
                        <label for="tanggal_selesai" class="block mb-1 font-medium">Tanggal Selesai</label>
                        <input type="datetime-local" id="tanggal_selesai" name="tanggal_selesai" required
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('tanggal_selesai', isset($event['tanggal_selesai']) ? \Carbon\Carbon::parse($event['tanggal_selesai'])->format('Y-m-d\TH:i') : '') }}">
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="mulai_pendaftaran" class="block mb-1 font-medium">Mulai Pendaftaran</label>
                        <input type="datetime-local" id="mulai_pendaftaran" name="mulai_pendaftaran" required
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('mulai_pendaftaran', isset($event['mulai_pendaftaran']) ? \Carbon\Carbon::parse($event['mulai_pendaftaran'])->format('Y-m-d\TH:i') : '') }}">
                    </div>
                    <div>
                        <label for="batas_pendaftaran" class="block mb-1 font-medium">Batas Pendaftaran</label>
                        <input type="datetime-local" id="batas_pendaftaran" name="batas_pendaftaran" required
                            class="w-full border rounded px-3 py-2"
                            value="{{ old('batas_pendaftaran', isset($event['batas_pendaftaran']) ? \Carbon\Carbon::parse($event['batas_pendaftaran'])->format('Y-m-d\TH:i') : '') }}">
                    </div>
                </div>

                <div>
                    <label for="lokasi" class="block mb-1 font-medium">Lokasi</label>
                    <input type="text" class="w-full border rounded px-3 py-2" id="lokasi" name="lokasi" required
                        placeholder="Contoh: Aula Universitas XYZ" value="{{ $event['lokasi'] }}">
                </div>

                <div>
                    <label for="speaker" class="block mb-1 font-medium">Speaker</label>
                    <input type="text" class="w-full border rounded px-3 py-2" id="speaker" name="speaker" required
                        placeholder="Contoh: Dr. John Doe, Ir. Jane Doe" value="{{ $event['speaker'] }}">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label for="biaya" class="block mb-1 font-medium">Biaya Registrasi</label>
                        <input type="number" class="w-full border rounded px-3 py-2" id="biaya" name="biaya" required
                            placeholder="Contoh: 50000" value="{{ $event['biaya'] }}">
                    </div>
                    <div>
                        <label for="kuota" class="block mb-1 font-medium">Kuota Maksimal</label>
                        <input type="number" class="w-full border rounded px-3 py-2" id="kuota" name="kuota" required
                            placeholder="Contoh: 200" value="{{ $event['maks_peserta'] }}">
                    </div>
                    <div hidden>
                        <label for="id_panitia" class="block mb-1 font-medium">Kuota Maksimal</label>
                        <input type="text" class="w-full border rounded px-3 py-2" id="id_panitia" name="id_panitia"
                            value="{{ $event['id_panitia'] }}" required placeholder="Contoh: 200">
                    </div>
                    <div hidden>
                        <label for="status" class="block mb-1 font-medium">Status</label>
                        <input type="text" class="w-full border rounded px-3 py-2" id="status" name="status"
                            value="{{ $event['status'] }}" required placeholder="Contoh: 200">
                    </div>
                    <div hidden>
                        <label for="today" class="block mb-1 font-medium">today</label>
                        <input type="datetime-local" class="w-full border rounded px-3 py-2" id="today"
                            name="today" value="{{ old('today', date('Y-m-d\TH:i')) }}" required
                            placeholder="Contoh: 200">
                    </div>
                </div>
                {{-- {{dd($event)}} --}}
                <div>
                    <label for="tipe" class="block mb-1 font-medium">Tipe Event</label>
                    <select id="tipe" name="tipe" class="w-full border rounded px-3 py-2">
                        <option value="" disabled selected>Pilih Tipe</option>
                        <option value="Sertif Umum" {{ $event['tipe'] == 'Sertif Umum' ? 'selected' : '' }}>Sertifikat Umum (Harus hadir Semua Sesi)</option>
                        <option value="Sertif Per Sesi" {{ $event['tipe'] == 'Sertif Per Sesi' ? 'selected' : '' }}>Sertifikat Per Sesi</option>
                    </select>
                </div>

                <div>
                    <label for="status" class="block mb-1 font-medium">Status</label>
                    <select id="status" name="status" class="w-full border rounded px-3 py-2">
                        <option value="" disabled selected>Pilih Status</option>
                        <option value="Open" {{ $event['status'] == 'Open' ? 'selected' : '' }}>Open</option>
                        <option value="Closed" {{ $event['status'] == 'Closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                </div>

                <div>
                    <label for="deskripsi" class="block mb-1 font-medium">Deskripsi Event</label>
                    <textarea class="w-full border rounded px-3 py-2" id="deskripsi" name="deskripsi" rows="4"
                        placeholder="Tuliskan deskripsi singkat event..." required>{{ $event['deskripsi'] }}</textarea>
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
                        <input id="poster" name="poster" type="file" class="hidden"
                            onchange="updateFileName(this)" accept=".png, .jpg, .jpeg">
                    </label>
                </div>

                <!-- Sessions -->
                <div>
                    <div class="flex justify-between items-center mb-2">
                        <label class="block text-lg font-medium">Sesi Event</label>
                        <button type="button" onclick="addSession()"
                            class="px-3 py-1 bg-green-600 text-white text-sm rounded hover:bg-green-700">+ Tambah
                            Sesi</button>
                    </div>
                    <div id="sessions">
                        @if ($event['details'])
                            @foreach ($event['details'] as $i => $session)
                                <div class="border p-4 rounded-lg mb-4 bg-gray-50 relative">
                                    <input type="hidden" name="sessions[{{ $i }}][_id]"
                                        value="{{ $session['_id'] ?? '' }}">
                                    <div class="mb-2">
                                        <label class="block text-sm font-medium">Judul Sesi</label>
                                        <input type="text" name="sessions[{{ $i }}][title]"
                                            class="w-full border rounded px-3 py-2"
                                            value="{{ $session['title'] ?? '' }}">
                                    </div>
                                    <div class="grid grid-cols-2 gap-4 mb-2">
                                        <div>
                                            <label class="block text-sm font-medium">Waktu Mulai</label>
                                            <input type="datetime-local"
                                                name="sessions[{{ $i }}][waktu_mulai]"
                                                class="w-full border rounded px-3 py-2"
                                                value="{{ old('waktu_mulai', isset($session['waktu_mulai']) ? \Carbon\Carbon::parse($session['waktu_mulai'])->format('Y-m-d\TH:i') : '') }}">
                                        </div>
                                        <div>
                                            <label class="block text-sm font-medium">Waktu Selesai</label>
                                            <input type="datetime-local"
                                                name="sessions[{{ $i }}][waktu_selesai]"
                                                class="w-full border rounded px-3 py-2"
                                                value="{{ old('waktu_selesai', isset($session['waktu_selesai']) ? \Carbon\Carbon::parse($session['waktu_selesai'])->format('Y-m-d\TH:i') : '') }}">
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="block text-sm font-medium">Lokasi</label>
                                        <input type="text" name="sessions[{{ $i }}][lokasi]"
                                            class="w-full border rounded px-3 py-2"
                                            value="{{ $session['lokasi'] ?? '' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="block text-sm font-medium">Pembicara</label>
                                        <input type="text" name="sessions[{{ $i }}][speaker]"
                                            class="w-full border rounded px-3 py-2"
                                            value="{{ $session['speaker'] ?? '' }}">
                                    </div>
                                    <div class="mb-2">
                                        <label class="block text-sm font-medium">Deskripsi</label>
                                        <textarea name="sessions[{{ $i }}][deskripsi]" class="w-full border rounded px-3 py-2">{{ $session['deskripsi'] ?? '' }}</textarea>
                                    </div>

                                    @if ($today->lt($mulai))
                                        <button type="button"
                                            class="px-3 py-1 mt-1 bg-red-500 text-white rounded hover:bg-red-700"
                                            onclick="deleteSession('{{ route('panitia-event-delete', ['idDetail' => $session['_id']]) }}', 'sesi')">Hapus
                                            Sesi</button>
                                    @else
                                        <button type="button"
                                            class="px-3 py-1 mt-1 bg-red-300 text-white rounded cursor-not-allowed"
                                            disabled>Hapus Sesi</button>
                                    @endif
                                </div>
                            @endforeach
                        @endif
                    </div>
                </div>

                <div class="flex justify-end gap-4">

                    @if ($today->lt($mulai))
                        <button type="button" class="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-700"
                            onclick="deleteSession('{{ route('panitia-event-delete', ['idDetail' => $event['_id']]) }}', 'event')">Hapus
                            Event</button>
                    @else
                        <button type="button" class="px-4 py-2 bg-red-300 text-white rounded cursor-not-allowed"
                            disabled>Hapus Event</button>
                    @endif


                    <a href="javascript:history.back()"><button type="button"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 text-md">Batal</button></a>

                    <button type="submit" class="px-4 text-md bg-blue-600 text-white rounded hover:bg-blue-700">Edit
                        Event</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('ExtraJS')
    {{-- <script>
        Swal.fire({
            title: "Are you sure?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!"
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: "Deleted!",
                    text: "Your file has been deleted.",
                    icon: "success"
                });
            }
        });
    </script> --}}

    <script>
        function deleteSession(actionUrl, type = 'event') {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    // Buat elemen form
                    const form = document.createElement('form');
                    form.action = actionUrl;
                    form.method = 'POST';
                    form.style.display = 'none';

                    // Tambahkan CSRF token
                    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                    const csrfInput = document.createElement('input');
                    csrfInput.type = 'hidden';
                    csrfInput.name = '_token';
                    csrfInput.value = csrfToken;
                    form.appendChild(csrfInput);

                    // Tambahkan input method DELETE
                    const methodInput = document.createElement('input');
                    methodInput.type = 'hidden';
                    methodInput.name = '_method';
                    methodInput.value = 'DELETE';
                    form.appendChild(methodInput);

                    // Kirim tipe (event atau session)
                    const typeInput = document.createElement('input');
                    typeInput.type = 'hidden';
                    typeInput.name = 'type';
                    typeInput.value = type;
                    form.appendChild(typeInput);

                    // Tambahkan ke body dan submit
                    document.body.appendChild(form);
                    form.submit();

                }
            });


        }
    </script>


    <script>
        function updateFileName(input) {
            const fileName = input.files.length > 0 ? input.files[0].name : "Pilih file";
            document.getElementById("file-name").innerText = fileName;
        }
    </script>

    <script>
        function updateFileName(input) {
            const fileName = input.files.length > 0 ? input.files[0].name : "Pilih file";
            document.getElementById("file-name").innerText = fileName;
        }

        function addSession() {
            const container = document.getElementById('sessions');
            const sessionIndex = container.children.length;

            const sessionHTML = `
        <div class="border p-4 rounded-lg mb-4 bg-gray-50 relative">
          <button type="button" class="absolute top-2 right-2 text-red-500 hover:text-red-700" onclick="this.parentElement.remove()">✕</button>
          <div class="mb-2">
            <label class="block text-sm font-medium">Judul Sesi</label>
            <input type="text" name="sessions[${sessionIndex}][title]" class="w-full border rounded px-3 py-2">
          </div>
          <div class="grid grid-cols-2 gap-4 mb-2">
            <div>
              <label class="block text-sm font-medium">Waktu Mulai</label>
              <input type="datetime-local" name="sessions[${sessionIndex}][waktu_mulai]" class="w-full border rounded px-3 py-2">
            </div>
            <div>
              <label class="block text-sm font-medium">Waktu Selesai</label>
              <input type="datetime-local" name="sessions[${sessionIndex}][waktu_selesai]" class="w-full border rounded px-3 py-2">
            </div>
          </div>
          <div class="mb-2">
            <label class="block text-sm font-medium">Lokasi</label>
            <input type="text" name="sessions[${sessionIndex}][lokasi]" class="w-full border rounded px-3 py-2">
          </div>
          <div class="mb-2">
            <label class="block text-sm font-medium">Pembicara</label>
            <input type="text" name="sessions[${sessionIndex}][speaker]" class="w-full border rounded px-3 py-2">
          </div>
          <div class="mb-2">
            <label class="block text-sm font-medium">Deskripsi</label>
            <textarea name="sessions[${sessionIndex}][deskripsi]" class="w-full border rounded px-3 py-2"></textarea>
          </div>
        </div>
      `;

            container.insertAdjacentHTML('beforeend', sessionHTML);
        }
    </script>
@endsection
