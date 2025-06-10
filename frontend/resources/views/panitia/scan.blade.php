@extends('layouts.layout')

@section('content')
    <main class="flex-1 overflow-y-auto p-6">
        {{-- <div class="p-6">
            <h2 class="text-xl font-bold mb-4">Scan Kehadiran</h2>

            <div id="qr-reader" style="width: 400px;"></div>
            <div id="qr-reader-results" class="mt-4 text-green-600 font-medium"></div>
        </div> --}}
        {{-- {{dd($data)}} --}}
        <div class="min-h-screen bg-gray-100 flex flex-col items-center justify-center p-4">
            <div class="bg-white shadow-xl rounded-2xl p-8 max-w-xl w-full">
                <h1 class="text-2xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5H7a2 2 0 00-2 2v2m10-4h2a2 2 0 012 2v2M9 19H7a2 2 0 01-2-2v-2m10 4h2a2 2 0 002-2v-2" />
                    </svg>
                    Scan Kehadiran
                </h1>
                {{-- {{dd(session('data'))}} --}}
                <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                    Event: {{ $data['title'] }}
                </h2>
                
                @if (!empty($data['title_sesi']) || !empty(session('data')['title_sesi']))
                    <h2 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        Sesi: {{ $data['title_sesi'] ?? session('data')['title_sesi'] ?? '-' }}
                    </h2>
                @endif

                <div id="qr-reader"
                    class="w-full border-2 border-dashed border-indigo-300 rounded-lg p-4 bg-gray-50 text-center">
                    <p class="text-gray-500">Arahkan kamera ke QR Code</p>
                </div>

                <div id="result" class="mt-6 hidden">
                    <div class="bg-green-100 text-green-800 p-4 rounded-lg shadow-md">
                        <h2 class="font-semibold mb-2">QR Detected:</h2>
                        <pre id="qr-content" class="text-sm overflow-x-auto whitespace-pre-wrap"></pre>
                    </div>
                </div>
            </div>
        </div>

        <form id="scanForm" action="{{ route('panitia-scan-update') }}" method="POST">
            @csrf
            <input type="hidden" name="qr_code" id="qr_code_input">
            <input type="hidden" name="datas" id="datas_input">
        </form>

    </main>
@endsection

@section('ExtraJS')
    @if (session('success') || session('scan_error'))
        <script>
            // Reload scanner setelah 3 detik
            setTimeout(() => {
                window.location.reload();
            }, 3000);
        </script>
    @endif
    <script>
        // function onScanSuccess(decodedText, decodedResult) {
        //     // Tampilkan hasilnya
        //     document.getElementById('qr-reader-results').innerText = `QR Detected: ${decodedText}`;
        //     const scanData = @json($data);

        //     // Kirim ke backend (contoh pakai fetch)
        //     fetch('/panitia/scanUpdate', {
        //             method: 'POST',
        //             headers: {
        //                 'Content-Type': 'application/json',
        //                 'Accept': 'application/json',
        //                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        //             },
        //             body: JSON.stringify({
        //                 qr_code: decodedText,
        //                 datas: scanData
        //             })
        //         })
        //     .then(res => res.json())
        //     .then(data => {
        //         alert(data.message || 'Scan sukses!');
        //     })
        //     .catch(err => {
        //         alert("Terjadi kesalahan saat mengirim ke server.");
        //         console.error(err);
        //     });

        //     // Stop scanning setelah 1x baca
        //     html5QrcodeScanner.clear();
        // }
        let alreadyScanned = false; // tambahkan flag
        const scanData = @json($data); // Ambil data dari Blade

        function onScanSuccess(decodedText) {
            if (alreadyScanned) return; // Cegah proses ulang
            alreadyScanned = true; // Set flag agar tidak scan lagi
            document.getElementById('qr_code_input').value = decodedText;
            document.getElementById('datas_input').value = JSON.stringify(scanData);

            // Optional: Stop scanner supaya kamera pause
            html5QrcodeScanner.clear().then(() => {
                console.log("Scanner stopped.");
            }).catch(err => {
                console.error("Gagal menghentikan scanner: ", err);
            });

            // Submit form otomatis
            document.getElementById('scanForm').submit();
        }

        function onScanError(errorMessage) {
            // Tidak perlu log tiap kali error minor (mis. kamera delay)
        }

        const html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader", {
                fps: 10,
                qrbox: 250
            });
        html5QrcodeScanner.render(onScanSuccess, onScanError);
    </script>
@endsection

@section('ExtraCSS')
    <style>
        #qr-reader__dashboard_section video {
            transform: scaleX(-1);
            -webkit-transform: scaleX(-1);
            /* Safari */
        }
    </style>
@endsection
