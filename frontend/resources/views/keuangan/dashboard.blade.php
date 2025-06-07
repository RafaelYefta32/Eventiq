@extends('layouts.layout')

@section('content')
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard Panitia</h1>

        {{-- Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
            <div class="bg-white p-5 shadow rounded-lg">
                <h2 class="text-lg font-semibold">Total Event</h2>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalEvents }}</p>
            </div>
            <div class="bg-white p-5 shadow rounded-lg">
                <h2 class="text-lg font-semibold">Total Pemasukkan</h2>
                <p class="text-3xl font-bold text-green-600 mt-2">Rp{{ number_format($totalPemasukkan, 0, ',', '.') }}</p>
            </div>
        </div>

        {{-- Chart --}}
        <div class="bg-white p-5 shadow rounded-lg mb-8">
            <h2 class="text-lg font-semibold mb-4">Jumlah Pemasukkan per Bulan</h2>
            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md w-full min-w-[400px] h-auto">
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Jumlah Pemasukkan</h1>

                <div class="flex flex-col items-center">
                    <!-- Chart -->
                    <div class="chart-container w-full max-w-[800px] h-[300px]">
                        <canvas id="lineChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Event Terbaru --}}
        {{-- <div class="bg-white p-5 shadow rounded-lg">
            <h2 class="text-lg font-semibold mb-4">Event Terbaru</h2>
            <ul class="divide-y">
                @foreach ($recentEvents as $event)
                    <li class="py-3">
                        <div class="font-semibold">{{ $event['title'] }}</div>
                        <div class="text-sm text-gray-500">Tanggal:
                            {{ \Carbon\Carbon::parse($event['tanggal_mulai'])->format('d M Y') }}</div>
                    </li>
                @endforeach
            </ul>
        </div> --}}
    </div>
@endsection

@section('ExtraJS')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-piecelabel@0.3.0"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>


    <script>
        // var pieChart = document.getElementById("pieChart").getContext("2d");
        var lineChart = document.getElementById("lineChart").getContext("2d");

        var myLineChart = new Chart(lineChart, {
            type: "line",
            data: {
                labels: [
                    "Jan",
                    "Feb",
                    "Mar",
                    "Apr",
                    "May",
                    "Jun",
                    "Jul",
                    "Aug",
                    "Sep",
                    "Oct",
                    "Nov",
                    "Dec",
                ],
                datasets: [{
                    label: "Revenue",
                    borderColor: "#1d7af3",
                    pointBorderColor: "#FFF",
                    pointBackgroundColor: "#1d7af3",
                    pointBorderWidth: 2,
                    pointHoverRadius: 4,
                    pointHoverBorderWidth: 1,
                    pointRadius: 4,
                    backgroundColor: "transparent",
                    fill: true,
                    borderWidth: 2,
                    data: [
                        {{ $monthlyRevenue[0] }}, {{ $monthlyRevenue[1] }}, {{ $monthlyRevenue[2] }},
                        {{ $monthlyRevenue[3] }}, {{ $monthlyRevenue[4] }}, {{ $monthlyRevenue[5] }},
                        {{ $monthlyRevenue[6] }}, {{ $monthlyRevenue[7] }}, {{ $monthlyRevenue[8] }},
                        {{ $monthlyRevenue[9] }}, {{ $monthlyRevenue[10] }},
                        {{ $monthlyRevenue[11] }}
                    ],
                }, ],
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                legend: {
                    position: "bottom",
                    labels: {
                        padding: 10,
                        fontColor: "#1d7af3",
                    },
                },
                tooltips: {
                    bodySpacing: 4,
                    mode: "nearest",
                    intersect: 0,
                    position: "nearest",
                    xPadding: 10,
                    yPadding: 10,
                    caretPadding: 10,
                },
                layout: {
                    padding: {
                        left: 15,
                        right: 15,
                        top: 15,
                        bottom: 15
                    },
                },
            },
        });
    </script>
@endsection
