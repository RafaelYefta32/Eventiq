@extends('layouts.app')

@section('content')
    {{-- {{ dd($jwt_user) }} --}}
    <section class="bg-gray-900/70 dark:bg-gray-800 pt-20 min-h-[500px]"
        style="background-image: url('{{ asset('img/bg-evnt2.jpeg') }}'); background-attachment: fixed;
        background-position: center;
        background-repeat: no-repeat;
        background-size: cover;
        background-blend-mode: multiply;">
        <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16 lg:px-12 dark:bg-gray-900/70 rounded-lg">
            <h1
                class="mb-4 text-4xl font-extrabold tracking-tight leading-none text-white md:text-5xl lg:text-6xl dark:text-gray-100">
                Welcome to Event Management System</h1>
            <p class="mb-8 text-lg font-normal text-white lg:text-xl sm:px-16 xl:px-48 dark:text-gray-300">
                Discover and manage a variety of exciting events with ease. Register as a member to create, organize, and
                join your favorite events.
            </p>
            <div class="flex flex-col mb-8 lg:mb-16 space-y-4 sm:flex-row sm:justify-center sm:space-y-0 sm:space-x-4">
                <a href="#"
                    class="inline-flex justify-center items-center py-3 px-4 text-base font-medium text-center text-white rounded-lg border border-white hover:bg-white hover:text-blue-700 focus:ring-4 focus:ring-gray-200 dark:text-gray-100 dark:border-gray-100 dark:hover:bg-gray-100 dark:hover:text-gray-900 dark:focus:ring-gray-700 backdrop-blur-sm">
                    Browse Events
                </a>
            </div>
        </div>
    </section>

    <div class="bg-[#F4F6F8]">
        {{-- <div class="mx-auto max-w-2xl px-10 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
            <h2 class="text-3xl font-bold tracking-tight text-gray-900 mb-5">Upcoming Events</h2>

            <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8 justify-center place-items-center">
                <div class="card" style="width: 17rem;">
                    <img src="{{ asset('img/fly-evnt.jpg') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                            card's content.</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                    </ul>
                </div>
                <div class="card" style="width: 17rem;">
                    <img src="{{ asset('img/fly-evnt.jpg') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                            card's content.</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                    </ul>
                </div>
                <div class="card" style="width: 17rem;">
                    <img src="{{ asset('img/fly-evnt.jpg') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                            card's content.</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                    </ul>
                </div>
                <div class="card" style="width: 17rem;">
                    <img src="{{ asset('img/fly-evnt.jpg') }}" class="card-img-top" alt="...">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the
                            card's content.</p>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">An item</li>
                    </ul>
                </div>
            </div>
        </div> --}}
        <section class="px-6 py-8">
            <h2 class="text-3xl font-bold text-gray-800 mb-10 mt-10">Upcoming Event</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                <!-- Card 1 -->
                <div class="bg-white rounded-lg shadow overflow-hidden border">
                    <a href="{{ route('event-detail') }}">
                        <img src="{{ asset('img/fly-evnt.jpg') }}" class="w-full aspect-[4/3] object-contain" />
                        <div class="p-4">
                            <h3 class="font-bold text-lg mb-1">RHAPSODIE WITH SCRAF 2025</h3>
                            <p class="text-sm text-gray-600 mb-1">30 Agustus 2025</p>
                            <p class="text-sm text-gray-500 mb-2">SWASANA BRIN THAMRIN CONVENTION...</p>
                            <div class="flex justify-between text-sm text-gray-700 font-semibold">
                                <span>Mulai Dari</span>
                                <span class="text-black">Rp 60.000</span>
                            </div>
                        </div>
                    </a>
                </div>
                
            </div>
        </section>
    </div>
@endsection
