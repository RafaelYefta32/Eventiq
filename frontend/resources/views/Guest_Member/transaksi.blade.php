@extends('layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-10 mt-10 mb-20">
        <h1 class="text-3xl font-bold mb-6">Transaksi</h1>

        <div class="flex flex-col md:flex-row items-center gap-4 mb-6">
            <div class="w-full md:w-auto md:ml-auto">
                <form action="{{ route('transaksi', ['search' => 'transaksi']) }}" method="GET">
                    <select class="w-full md:w-56 border rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-400" onchange="this.form.submit()" name="search">
                        <option value="all">All Transaction</option>
                        <option value="Paid">Payment Paid</option>
                        <option value="Menunggu Approval">Waiting for Approval</option>
                        <option value="Expired">Payment Expired</option>
                        <option value="Pending">Waiting for Payment</option>
                    </select>
                </form>
            </div>
        </div>

        @if (empty($datas) || count($datas) === 0)
            <!-- Jika tidak ada transaksi -->
            <div class="text-center mt-20">
                <img src="{{ asset('img/transaction_evnt.png') }}" alt="No Transaction"
                    class="mx-auto mb-2 w-40 h-40 object-contain" />
                <p class="text-2xl font-black">Belum Ada Transaksi</p>
                <p class="text-gray-500">Riwayat transaksi Anda akan ditampilkan di sini.</p>
            </div>
        @else
            <!-- Kartu Transaksi -->
            @foreach ($datas as $data)
                <div class="border rounded-md overflow-hidden shadow-sm mb-4">

                    <div class="flex flex-col md:flex-row items-start gap-4 p-4 bg-gray-100">
                        <!-- Thumbnail Tiket -->
                        <img src="{{ \App\Support\MediaUrl::url('poster', $data['event']['poster']) }}" alt="Tiket"
                            class="w-40 h-40 object-cover border" />

                        <!-- Info Transaksi -->
                        <div class="flex flex-col w-full gap-10 h-full min-h-full">
                            <div>
                                <h2 class="font-semibold text-lg">
                                    {{ $data['event']['title'] }}
                                </h2>
                                @if ($data['payment_status'] === 'Pending')
                                    <p class="flex items-center text-orange-500 mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        Menunggu Pembayaran
                                    </p>
                                @elseif ($data['payment_status'] === 'Paid')
                                    <p class="flex items-center text-blue-500 mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        Sudah Dibayar
                                    </p>
                                @elseif ($data['payment_status'] === 'Approved')
                                    <p class="flex items-center text-green-500 mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        Disetujui
                                    </p>
                                @elseif ($data['payment_status'] === 'Expired')
                                    <p class="flex items-center text-red-500 mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M6 18L18 6M6 6l12 12" stroke-linecap="round" stroke-linejoin="round" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        Expired
                                    </p>
                                @elseif ($data['payment_status'] === 'Menunggu Approval')
                                    <p class="flex items-center text-blue-500 mt-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" stroke-width="2"
                                            viewBox="0 0 24 24">
                                            <path d="M12 8v4l3 3" />
                                            <circle cx="12" cy="12" r="10" />
                                        </svg>
                                        Menunggu Persetujuan
                                @endif

                            </div>
                            <div class="flex flex-col md:flex-row w-full items-start md:items-end gap-4">
                                <div class="flex-1 space-y-1">
                                    <p><span class="font-bold">Tanggal Registrasi:</span> <br>
                                        {{ \Carbon\Carbon::parse($data['regist_date'])->translatedFormat('d F Y, H.i') }}
                                        WIB</p>
                                </div>
                                <div class="flex-1 space-y-1">
                                    <p><span class="font-bold">Total:</span><br>
                                        Rp{{ number_format($data['event']['biaya'], 0, ',', '.') }}</p>
                                </div>
                                <!-- Tombol Detail -->
                                <div class="md:ml-6">
                                    <a href="{{ route('transaction-detail', ['id' => $data['_id']]) }}"
                                        class="bg-blue-100 text-blue-700 px-4 py-2 rounded-md font-medium hover:bg-blue-200">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>


                    </div>
                </div>
            @endforeach
        @endif




    </div>
@endsection
