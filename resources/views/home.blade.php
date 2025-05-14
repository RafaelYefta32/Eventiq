@extends('layouts.app')

@section('content')
    {{-- {{ dd(Auth::user()) }} --}}
    <section class="bg-gray-900/60 dark:bg-gray-800 pt-20 min-h-[600px]"
        style="background-image: url('{{ asset('img/bg-evnt.jpg') }}'); background-attachment: fixed;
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
                    class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                    Learn more
                    <svg class="ml-2 -mr-1 w-5 h-5" fill="currentColor" viewBox="0 0 20 20"
                        xmlns="http://www.w3.org/2000/svg">
                        <path fill-rule="evenodd"
                            d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z"
                            clip-rule="evenodd"></path>
                    </svg>
                </a>
                <a href="#"
                    class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-gray-900 rounded-lg border border-gray-400 hover:bg-gray-300 focus:ring-4 focus:ring-gray-200 dark:text-gray-100 dark:border-gray-600 dark:hover:bg-gray-700 dark:focus:ring-gray-700">
                    Browse Events
                </a>
            </div>
        </div>
    </section>

    <div class="bg-white">
        <div class="mx-auto max-w-2xl px-4 py-16 sm:px-6 sm:py-24 lg:max-w-7xl lg:px-8">
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">Upcoming Events</h2>

            <div class="mt-6 grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:grid-cols-3 xl:gap-x-8">
                <div class="group relative">
                    <img src="{{ asset('img/fly-evnt.jpg') }}"
                        alt="Front of men&#039;s Basic Tee in black."
                        class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80">
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="#">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    Event Dummy 1
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Friday, 16 May 2025</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Rp. 50.000</p>
                    </div>
                </div>
                <div class="group relative">
                    <img src="{{ asset('img/fly-evnt.jpg') }}"
                        alt="Front of men&#039;s Basic Tee in black."
                        class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80">
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="#">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    Event Dummy 1
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Friday, 16 May 2025</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Rp. 50.000</p>
                    </div>
                </div>
                <div class="group relative">
                    <img src="{{ asset('img/fly-evnt.jpg') }}"
                        alt="Front of men&#039;s Basic Tee in black."
                        class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:aspect-auto lg:h-80">
                    <div class="mt-4 flex justify-between">
                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="#">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    Event Dummy 1
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">Friday, 16 May 2025</p>
                        </div>
                        <p class="text-sm font-medium text-gray-900">Rp. 50.000</p>
                    </div>
                </div>
                

                <!-- More products... -->
            </div>
        </div>
    </div>
@endsection
