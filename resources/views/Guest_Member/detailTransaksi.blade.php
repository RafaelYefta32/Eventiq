@extends('layouts.app')

@section('content')
    <!-- Header & Tombol -->
    <div class="max-w-6xl mx-auto px-4 py-10 mt-10">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Detail Transaksi</h1>
            <div class="flex gap-4">
                {{-- kedua tombol dibawah hanya muncul jika status Pembayaran masih waiting (nanti dibuat if else) --}}
                <button class="bg-red-100 text-red-600 px-4 py-2 rounded-md font-semibold hover:bg-red-200">
                    Batalkan Transaksi
                </button>
                <button class="bg-blue-700 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-800">
                    Bayar Sekarang
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kartu Event -->
            <div class="border rounded-lg overflow-hidden shadow-sm">
                <img src="{{ asset('img/fly-evnt.jpg') }}" alt="Gambar Tiket" class="w-full object-cover">
                <div class="p-4">
                    <h2 class="font-semibold text-lg truncate">Avatar: The Legend of Aang – A Musical Journey</h2>
                    <p class="text-sm text-gray-600 mt-1">12 Juni 2025</p>
                    <p class="text-sm text-gray-500">Aryaduta Grand Ballroom</p>
                </div>
                <div class="border-t px-4 py-2 text-blue-600 font-medium">
                    <a href="{{ route('event-detail') }}">Lihat Detail Acara</a>
                </div>
            </div>

            <!-- Detail Pesanan -->
            <div class="space-y-6">
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-4">Detail Pesanan</h3>
                    <div class="grid grid-cols-2 text-sm gap-y-3">
                        <div class="text-gray-600">Nomor Faktur</div>
                        <div>yp-0517252065211-092995</div>

                        <div class="text-gray-600">Status</div>
                        <div class="text-orange-500 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4l3 3" />
                            </svg>
                            Waiting For Payment
                        </div>

                        <div class="text-gray-600">Tanggal Transaksi</div>
                        <div>17 Mei 2025, 12:52 WIB</div>

                        <div class="text-gray-600">Jumlah</div>
                        <div>2 Tiket</div>

                        <div class="text-gray-600">Metode Pembayaran</div>
                        <div>QRIS</div>

                        <div class="text-gray-600">Total Pembayaran</div>
                        <div>Rp 542.125</div>
                    </div>
                    <div class="mt-4 text-right text-blue-600">
                        <a href="#">Lihat Detail</a>
                    </div>
                </div>

                <!-- Detail Pembeli -->
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-4">Detail Pembeli</h3>
                    <div class="text-sm space-y-2">
                        <div>
                            <div class="text-gray-600">Email</div>
                            <div class="font-medium">rafaeljoe321@gmail.com</div>
                            <p class="text-gray-500">E-Tiket akan dikirim ke email ini</p>
                        </div>
                        <div>
                            <div class="text-gray-600">Nama Lengkap</div>
                            <div>Rafael Yefta</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
