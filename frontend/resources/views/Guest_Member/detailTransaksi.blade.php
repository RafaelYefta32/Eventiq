@extends('layouts.app')

@section('content')
    <!-- Header & Tombol -->
    <div class="max-w-6xl mx-auto px-4 py-10 mt-10">

        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-bold">Detail Transaksi</h1>
            <div class="flex gap-4">
                {{-- kedua tombol dibawah hanya muncul jika status Pembayaran masih waiting (nanti dibuat if else) --}}
                @if ($data['payment_status'] === 'Pending')
                    <form action="{{ route('transaction-cancel', ['id' => $data['_id']]) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-100 text-red-600 px-4 py-2 rounded-md font-semibold hover:bg-red-200"
                            type="submit">
                            Batalkan Pendaftaran
                        </button>
                    </form>
                    {{-- {{dd($token)}} --}}

                    <button class="bg-blue-700 text-white px-4 py-2 rounded-md font-semibold hover:bg-blue-800"
                        id="pay-button">
                        Bayar Sekarang
                    </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Kartu Event -->
            <div class="border rounded-lg overflow-hidden shadow-sm">
                <img src="{{ \App\Support\MediaUrl::url('poster', $data['event']['poster']) }}" alt="Gambar Tiket"
                    class="w-full object-cover">
                <div class="p-4">
                    <h2 class="font-semibold text-lg truncate">{{ $data['event']['title'] }}</h2>
                    <p class="text-sm text-gray-600 mt-1">
                        {{ \Carbon\Carbon::parse($data['event']['tanggal_mulai'])->translatedFormat('d F Y, H.i') }} WIB -
                        {{ \Carbon\Carbon::parse($data['event']['tanggal_selesai'])->translatedFormat('d F Y, H.i') }} WIB
                    </p>
                    <p class="text-sm text-gray-500">{{ $data['event']['lokasi'] }}</p>
                </div>
            </div>

            <!-- Detail Event -->
            <div class="space-y-6">
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-4">Detail Event</h3>
                    <div class="grid grid-cols-2 text-sm gap-y-3">
                        <div class="text-gray-600">Nama Event</div>
                        <div>{{ $data['event']['title'] }}</div>

                        <div class="text-gray-600">Status</div>
                        @if ($data['payment_status'] === 'Pending')
                            <p class="flex items-center text-orange-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                Menunggu Pembayaran
                            </p>
                        @elseif ($data['payment_status'] === 'Paid')
                            <p class="flex items-center text-blue-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                Sudah Dibayar
                            </p>
                        @elseif ($data['payment_status'] === 'Menunggu Approval')
                            <p class="flex items-center text-blue-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M12 8v4l3 3" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                Menunggu Persetujuan
                        @elseif ($data['payment_status'] === 'Expired')
                            <p class="flex items-center text-red-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                Expired
                            </p>
                        @elseif ($data['payment_status'] === 'Approved')
                            <p class="flex items-center text-green-500">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                    viewBox="0 0 24 24">
                                    <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                                    <circle cx="12" cy="12" r="10" />
                                </svg>
                                Disetujui
                            </p>
                        @endif

                        <div class="text-gray-600">Tanggal Transaksi</div>
                        <div>{{ \Carbon\Carbon::parse($data['event']['tanggal_mulai'])->translatedFormat('d F Y, H.i') }}
                            WIB -
                            {{ \Carbon\Carbon::parse($data['event']['tanggal_selesai'])->translatedFormat('d F Y, H.i') }}
                            WIB</div>

                        <div class="text-gray-600">Lokasi</div>
                        <div>{{ $data['event']['lokasi'] }}</div>

                        <div class="text-gray-600">Speaker</div>
                        <div>{{ $data['event']['speaker'] }}</div>

                        <div class="text-gray-600">Harga</div>
                        <div>Rp{{ number_format($data['event']['biaya'], 0, ',', '.') }}</div>
                    </div>
                    @if ($data['payment_status'] === 'Paid')
                        <form action="{{ route('event-regist-update', ['id' => $data['_id']]) }}" method="POST" enctype="multipart/form-data" class="mt-4">
                            @csrf
                            @method('PUT')
                            <label class="block text-gray-600 mb-2" for="payment_proof">Upload Bukti Pembayaran</label>
                            <input type="file" name="payment_proof" id="payment_proof" accept="image/*,application/pdf"
                                class="block w-full text-sm text-gray-700 border border-gray-300 rounded-md mb-2" required>
                            @error('payment_proof')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                            @enderror
                            <button type="submit"
                                class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 font-semibold">
                                Upload
                            </button>
                        </form>
                    @endif
                    <div class="mt-4 text-right text-blue-600">
                        <a href="{{ route('event-detail', ['id' => $data['event']['_id']]) }}">Lihat Detail</a>
                    </div>
                </div>

                <!-- Detail Peserta -->
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-4">Detail Peserta</h3>
                    <div class="text-sm space-y-2">
                        <div>
                            <div class="text-gray-600">Email</div>
                            <div class="font-medium">{{ $user['email'] }}</div>
                            <p class="text-gray-500">QR Pendaftaran akan dikirim ke email ini</p>
                        </div>
                        <div>
                            <div class="text-gray-600">Nama Lengkap</div>
                            <div>{{ $user['name'] }}</div>
                        </div>
                    </div>
                </div>

                <!-- Detail Sesi -->
                <div class="border rounded-lg p-4">
                    <h3 class="font-semibold text-lg mb-4">Detail Sesi Terdaftar</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        @foreach ($data['details'] as $session)
                            <div class="border rounded-lg p-4 shadow-sm bg-white">
                                <h3 class="text-md font-semibold text-gray-800 mb-1">
                                    {{ $session['event_detail']['title'] }}</h3>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Waktu:</strong>
                                    {{ \Carbon\Carbon::parse($session['event_detail']['waktu_mulai'])->translatedFormat('d F Y, H.i') }}
                                    WIB -
                                    {{ \Carbon\Carbon::parse($session['event_detail']['waktu_selesai'])->translatedFormat('d F Y, H.i') }}
                                    WIB
                                </p>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Speaker:</strong> {{ $session['event_detail']['speaker'] }}
                                </p>
                                <p class="text-sm text-gray-600 mb-1">
                                    <strong>Lokasi:</strong> {{ $session['event_detail']['lokasi'] }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('ExtraJS')
    <script type="text/javascript">
        // For example trigger on button clicked, or any time you need
        var payButton = document.getElementById('pay-button');
        payButton.addEventListener('click', function() {
            // Trigger snap popup. @TODO: Replace TRANSACTION_TOKEN_HERE with your transaction token
            window.snap.pay('{{ $token }}', {
                onSuccess: function(result) {
                    /* You may add your own implementation here */
                    alert("payment success!"); // replace with your own success handler
                    window.location.href = "{{ route('transaction-detail', ['id' => $data['_id']]) }}";
                },
                onPending: function(result) {
                    /* You may add your own implementation here */
                    alert("wating your payment!"); // replace with your own pending handler
                    window.location.href =
                        "{{ route('transaction-detail', ['id' => $data['_id']]) }}#";
                },
                onError: function(result) {
                    /* You may add your own implementation here */
                    alert("payment failed!"); // replace with your own error handler
                },
                onClose: function() {
                    /* You may add your own implementation here */
                    alert('you closed the popup without finishing the payment');
                }
            });
            // customer will be redirected after completing payment pop-up
        });
    </script>
@endsection
