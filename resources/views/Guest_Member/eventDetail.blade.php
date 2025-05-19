@extends('layouts.app')

@section('content')
    <!-- Event Detail -->
    <div class="max-w-6xl mx-auto px-6 py-10 grid md:grid-cols-3 gap-6 mt-10">
        <div class="md:col-span-2">
            <div class="w-full aspect-[3/2]">

                <img src="{{ asset('img/fly-evnt.jpg') }}" class="rounded-lg w-full h-full object-cover" />
            </div>

            <section class="mt-6">
                <h2 class="text-2xl font-bold mb-4">Deskripsi</h2>
                <p class="text-gray-700" id="short-desc">
                    <strong>Teladan Charity Run</strong> by Teladan Manunggal Bhakti 2025 SMA N 1 Yogyakarta is here!
                    🎉<br><br>
                    Join us for <strong>Teladan Charity Run</strong>, an exciting 5K and 10K event run. Selain menyehatkan
                    fisik, <strong>Teladan Charity Run</strong> juga bertujuan untuk mendukung <strong>kegiatan
                        amal</strong> karena sebagian
                    <span id="dots">...</span>
                    <span id="more" class="hidden">
                        dari hasil event ini akan disumbangkan untuk kegiatan sosial. Ayo daftarkan dirimu dan rasakan
                        semangat kebersamaan sambil berolahraga! 🏃‍♂️💪
                    </span>
                </p>
                <button onclick="toggleReadMore()" id="readMoreBtn" class="mt-2 text-blue-600 hover:underline">Tampilkan
                    Lebih Banyak</button>
            </section>
        </div>

        <!-- Sticky Info Sidebar -->
        <div class="space-y-4 md:sticky md:top-20 h-fit">
            <div class="bg-white rounded-lg shadow p-4">
                <h3 class="font-bold text-lg">Teladan Charity Run</h3>
                <p class="text-sm text-gray-600 mt-1"><i class="far fa-calendar-alt mr-1"></i>15 Juni 2025</p>
                <p class="text-sm text-gray-600"><i class="far fa-clock mr-1"></i>04:10 WIB</p>
                <p class="text-sm text-gray-600 mb-1"><i class="fas fa-map-marker-alt mr-1"></i>Loman Park Hotel Yogyakarta
                </p>
                <a href="#" class="text-sm text-blue-600">Petunjuk Arah</a>
                <hr class="my-2">
                <p class="text-sm">Dibuat oleh <strong>SMA N 1 Yogyakarta</strong></p>
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <div class="flex justify-between font-semibold">
                    <span>Harga</span>
                    <span>Rp 140.000</span>
                </div>
                @if (!$jwt_user)
                    <button
                        class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold transition-colors"
                        data-modal-target="authModal" data-modal-toggle="authModal">Daftar
                        Sekarang</button>
                @else
                    <button
                        class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold transition-colors">Daftar
                        Sekarang</button>
                @endif
            </div>

            <div class="bg-white rounded-lg shadow p-4">
                <h4 class="font-semibold mb-2">Media Sosial</h4>
                <div class="grid grid-cols-2 gap-2">
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-instagram"></i>Instagram</button>
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-tiktok"></i>Tiktok</button>
                    <button class="border px-2 py-1 rounded flex items-center justify-center gap-2"><i
                            class="fab fa-whatsapp"></i>Whatsapp</button>
                </div>
            </div>
        </div>

        <!-- Auth modal -->
        <div id="authModal" tabindex="-1" aria-hidden="true"
            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
            <div class="relative p-4 w-full max-w-md h-full md:h-auto">
                <!-- Modal content -->
                <div class="relative p-4 text-center bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                    <div class="flex justify-center items-center mb-4">
                        <h1 class="font-bold text-gray-700 text-xl">Login untuk mendaftar event</h1>
                        <button type="button"
                            class="text-gray-400 absolute right-2.5 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 ml-auto inline-flex items-center dark:hover:bg-gray-600 dark:hover:text-white"
                            data-modal-toggle="authModal">
                            <svg aria-hidden="true" class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                                xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd"
                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Close modal</span>
                        </button>
                    </div>

                    <div
                        class="w-16 h-16 rounded-full bg-blue-100 dark:bg-blue-900 p-3 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-10 h-10 text-blue-500 dark:text-blue-400" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" width="32" height="32" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M8 10V7a4 4 0 1 1 8 0v3h1a2 2 0 0 1 2 2v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7a2 2 0 0 1 2-2h1Zm2-3a2 2 0 1 1 4 0v3h-4V7Zm2 6a1 1 0 0 1 1 1v3a1 1 0 1 1-2 0v-3a1 1 0 0 1 1-1Z"
                                clip-rule="evenodd" />
                        </svg>

                        <span class="sr-only">Success</span>
                    </div>
                    <p class="mb-4 text-md font-semibold text-gray-700 dark:text-white">Silahkan Login atau Registrasi
                        Member terlebih
                        dahulu untuk mendaftar event ini.</p>
                    </p>
                    <a href="{{ route('login') }}">

                        <button data-modal-toggle="successModal" type="button"
                            class="py-3 px-5 text-sm font-medium text-center text-white rounded-lg bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300">
                            Login
                        </button>
                    </a>
                </div>
            </div>
        </div>
    </div>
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
