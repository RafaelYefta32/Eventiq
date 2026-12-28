@extends('layouts.app')

@section('content')
    {{-- <div class="flex flex-col md:flex-row gap-6 p-6 max-w-6xl mx-auto mt-20">
        <!-- Kategori Sesi -->
        <div class="flex-1">
            <div class="bg-gradient-to-b from-gray-100 to-white p-4 rounded-md shadow-sm">
                <h2 class="text-lg font-semibold mb-4">Pilih Sesi</h2>

                <!-- Card Sesi -->
                <div class="space-y-4">
                    <!-- Sesi 1 -->
                    <div class="border rounded-md p-4 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">Sesi Pagi - Workshop AI Dasar</p>
                                <p class="text-sm text-gray-600">08.00 - 10.00 WIB</p>
                                <p class="text-sm text-gray-500 mt-1">Quota Tersisa: 20</p>
                            </div>
                            <button
                                class="bg-white border text-blue-600 border-blue-600 px-4 py-1 rounded-md hover:bg-blue-50 font-medium">Pilih</button>
                        </div>
                    </div>

                    <!-- Sesi 2 -->
                    <div class="border rounded-md p-4 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">Sesi Siang - AI untuk UMKM</p>
                                <p class="text-sm text-gray-600">11.00 - 13.00 WIB</p>
                                <p class="text-sm text-gray-500 mt-1">Quota Tersisa: 12</p>
                            </div>
                            <button
                                class="bg-white border text-blue-600 border-blue-600 px-4 py-1 rounded-md hover:bg-blue-50 font-medium">Pilih</button>
                        </div>
                    </div>

                    <!-- Sesi 3 -->
                    <div class="border rounded-md p-4 shadow-sm">
                        <div class="flex justify-between items-center">
                            <div>
                                <p class="font-medium text-gray-800">Sesi Sore - Panel Diskusi Startup</p>
                                <p class="text-sm text-gray-600">14.00 - 16.00 WIB</p>
                                <p class="text-sm text-gray-500 mt-1">Quota Tersisa: 5</p>
                            </div>
                            <button
                                class="bg-white border text-blue-600 border-blue-600 px-4 py-1 rounded-md hover:bg-blue-50 font-medium">Pilih</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan Pilihan -->
        <div class="w-full md:w-1/3">
            <div class="border rounded-md p-4 shadow-md sticky top-6">
                <h3 class="font-semibold text-lg mb-2">Ringkasan Pendaftaran</h3>

                <!-- Info Event -->
                <div class="flex gap-3 mb-4">
                    <img src="{{ \App\Support\MediaUrl::url('poster', $event['poster']) }}" alt="Poster Event"
                        class="rounded-md w-16 h-16 object-cover" />
                    <div class="text-sm">
                        <p class="font-medium">{{$event['title']}}</p>
                        <p class="text-gray-600">
                            {{ \Carbon\Carbon::parse($event['tanggal_mulai'])->translatedFormat('d F Y') }} -
                            {{ \Carbon\Carbon::parse($event['tanggal_selesai'])->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-gray-500 text-xs">{{$event['lokasi']}}</p>
                    </div>
                </div>

                <!-- Jumlah sesi dipilih -->
                <p class="text-sm text-gray-700 mb-2">2 Sesi Dipilih</p>

                <!-- Total -->
                <div class="flex justify-between text-sm font-medium mb-4">
                    <span>Harga</span>
                    <span>Rp{{ number_format($event['biaya'], 0, ',', '.') }}</span>
                </div>

                <!-- Tombol -->
                <button class="w-full bg-blue-600 text-white font-semibold py-2 rounded-md disabled:opacity-50">Daftar
                    Sekarang</button>
            </div>
        </div>
    </div> --}}
    <form action="{{ route('event-regist-store', ['id' => $event['_id']]) }}" method="POST"
        class="flex flex-col md:flex-row gap-6 p-6 max-w-6xl mx-auto mt-20 mb-40">
        @csrf

        @php
            use Carbon\Carbon;

            $tanggalMulai = Carbon::parse($event['tanggal_mulai']);
            $tanggalSelesai = Carbon::parse($event['tanggal_selesai']);
            $pendaftaranMulai = Carbon::parse($event['mulai_pendaftaran']);
            $pendaftaranSelesai = Carbon::parse($event['batas_pendaftaran']);
        @endphp

        <!-- Daftar Sesi -->
        <div class="flex-1">
            <div class="bg-gradient-to-b from-gray-100 to-white p-4 rounded-md shadow-sm">
                <div class="border rounded-lg p-4 shadow-lg">
                    <h3 class="font-semibold text-lg mb-4">Detail Pesanan</h3>
                    <div class="grid grid-cols-2 text-sm gap-y-3">
                        <div class="text-gray-600">Nama Event</div>
                        <div>{{ $event['title'] }}</div>

                        <div class="text-gray-600">Tanggal</div>
                        <div>{{ $tanggalMulai->translatedFormat('d F Y, H.i') }} WIB -
                            {{ $tanggalSelesai->translatedFormat('d F Y, H.i') }} WIB</div>

                        <div class="text-gray-600">Lokasi</div>
                        <div>{{ $event['lokasi'] }}</div>

                        <div class="text-gray-600">Speaker</div>
                        <div>{{ $event['speaker'] }}</div>

                        <div class="text-gray-600">Maks Peserta</div>
                        <div>{{ $event['maks_peserta'] }}</div>

                        <div class="text-gray-600">Tipe</div>
                        <div>
                            {{ $event['tipe'] === 'Sertif Umum' ? 'Sertifikat Umum (Harus hadir Semua Sesi)' : 'Mendapatkan Sertifikat untuk setiap sesi' }}
                        </div>
                    </div>
                    <div class="mt-4 text-right text-blue-600">
                        <a href="{{ route('event-detail', ['id' => $event['_id']]) }}">Lihat Detail</a>
                    </div>
                </div>

                @if ($event['details'] != null)
                    <h2 class="text-lg font-semibold mb-4">Pilih Sesi</h2>
                    {{-- {{ dd($event) }} --}}
                    <div class="space-y-4">
                        @foreach ($event['details'] as $sesi)
                            <div class="border-md rounded-md p-4 shadow-lg flex justify-between items-start">
                                <div>
                                    <label class="flex gap-3 items-start cursor-pointer">
                                        <input type="checkbox" name="sesi[]" value="{{ $sesi['_id'] }}"
                                            class="mt-1 w-5 h-5 text-blue-600 border-gray-300 rounded"
                                            @if ($event['tipe'] === 'Sertif Umum') checked disabled
                                            @elseif (old('sesi') && in_array($sesi->_id, old('sesi'))) checked @endif>
                                        {{-- Tambahkan hidden input agar tetap terkirim saat checkbox disabled --}}
                                        @if ($event['tipe'] === 'Sertif Umum')
                                            <input type="hidden" name="sesi[]" value="{{ $sesi['_id'] }}">
                                        @endif
                                        <div>
                                            <p class="font-medium text-gray-800">{{ $sesi['title'] }}</p>
                                            <p class="text-sm text-gray-600">
                                                {{ \Carbon\Carbon::parse($sesi['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                                WIB -
                                                {{ \Carbon\Carbon::parse($sesi['waktu_selesai'])->translatedFormat('d F Y, H.i') }}
                                                WIB
                                            </p>
                                            <p class="text-sm text-gray-500 mt-1">Kuota Tersisa:
                                                {{ $event['maks_peserta'] }}</p>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

            </div>
        </div>

        <!-- Ringkasan Pilihan -->
        <div class="w-full md:w-1/3">
            <div class="border rounded-md p-4 shadow-md sticky top-20">
                <h3 class="font-semibold text-lg mb-2">Ringkasan Pendaftaran</h3>

                <!-- Info Event -->
                <div class="flex gap-3 mb-4">
                    <img src="{{ \App\Support\MediaUrl::url('poster', $event['poster']) }}" alt="Poster Event"
                        class="rounded-md w-16 h-16 object-cover" />
                    <div class="text-sm">
                        <p class="font-medium">{{ $event['title'] }}</p>
                        <p class="text-gray-600">
                            {{ \Carbon\Carbon::parse($event['tanggal_mulai'])->translatedFormat('d F Y') }} -
                            {{ \Carbon\Carbon::parse($event['tanggal_selesai'])->translatedFormat('d F Y') }}
                        </p>
                        <p class="text-gray-500 text-xs">{{ $event['lokasi'] }}</p>
                    </div>
                </div>

                <!-- Total -->
                <div class="flex justify-between text-sm font-medium mb-4">
                    <span>Harga</span>
                    <span>Rp{{ number_format($event['biaya'], 0, ',', '.') }}</span>
                </div>

                <!-- Tombol -->
                <button type="submit" id="daftarBtn"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 rounded-md disabled:opacity-50"
                    @if (count($event['details']) > 0) disabled @endif>Daftar</button>

                @if (count($event['details']) > 0)
                    <script>
                        document.addEventListener('DOMContentLoaded', function() {
                            const sesiCheckboxes = document.querySelectorAll('input[name="sesi[]"]');
                            const daftarBtn = document.getElementById('daftarBtn');

                            function toggleButton() {
                                let checked = false;
                                sesiCheckboxes.forEach(cb => {
                                    if (cb.checked) checked = true;
                                });
                                daftarBtn.disabled = !checked;
                            }
                            sesiCheckboxes.forEach(cb => cb.addEventListener('change', toggleButton));
                            toggleButton();
                        });
                    </script>
                @endif
            </div>
        </div>
    </form>
@endsection

@section('ExtraJS')
@endsection
