@extends('layouts.guest')

@section('content')
    <!-- Session Status -->
    {{-- <x-auth-session-status class="mb-4" :status="session('status')" /> --}}

    {{-- <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form> --}}

    {{-- <div class="bg-white rounded-xl shadow-lg flex overflow-hidden w-full max-w-4xl">
        <!-- Left Panel -->
        <div class="bg-teal-700 text-white flex flex-col items-center justify-center w-1/3 p-6">
            <svg class="w-24 h-24 mb-4" xmlns="http://www.w3.org/2000/svg" fill="white" viewBox="0 0 24 24">
                <path
                    d="M17.6 9.48c-.38 0-.72.15-.98.4-.26.26-.4.6-.4.98s.14.72.4.98c.26.25.6.4.98.4.38 0 .72-.15.98-.4.25-.26.4-.6.4-.98s-.15-.72-.4-.98a1.39 1.39 0 00-.98-.4zm-11.2 0c-.38 0-.72.15-.98.4a1.39 1.39 0 00-.4.98c0 .38.15.72.4.98.26.25.6.4.98.4.38 0 .72-.15.98-.4.25-.26.4-.6.4-.98s-.15-.72-.4-.98a1.39 1.39 0 00-.98-.4zM12 15.4c-1.44 0-2.62.6-3.5 1.56a6.02 6.02 0 007 0c-.88-.96-2.06-1.56-3.5-1.56zm7.92-5.48c0-1.9-.66-3.6-1.72-4.96l.68-.7a.5.5 0 00-.36-.85h-2.1c-.2 0-.4.12-.47.3l-.42 1.04A6.91 6.91 0 0012 4c-1.2 0-2.34.3-3.32.84L8.25 4a.5.5 0 00-.47-.3H5.68a.5.5 0 00-.36.85l.68.7A8.47 8.47 0 004.28 9.9c0 1.78.52 3.4 1.4 4.8l-.84.84a.5.5 0 00.36.85h1.5a.5.5 0 00.47-.3l.56-1.36c.8.5 1.7.86 2.68 1.02.3.56.7 1.08 1.2 1.5H9.5a.5.5 0 00-.5.5v1a.5.5 0 00.5.5h5a.5.5 0 00.5-.5v-1a.5.5 0 00-.5-.5h-1.1c.5-.42.9-.94 1.2-1.5a7.98 7.98 0 002.68-1.02l.56 1.36a.5.5 0 00.47.3h1.5a.5.5 0 00.36-.85l-.84-.84c.88-1.4 1.4-3.02 1.4-4.8z" />
            </svg>
            <h2 class="text-xl font-semibold">Event System</h2>
        </div>

        <!-- Right Panel -->
        <div class="w-2/3 p-10">
            <h2 class="text-3xl font-semibold text-teal-700 mb-6 text-center">Log In</h2>
            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <input type="email" placeholder="john.doe@email.com" id="email" name="email"
                        class="w-full px-4 py-3 rounded shadow border border-teal-200 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                </div>
                <div>
                    <input type="password" placeholder="Password" id="password" name="password"
                        class="w-full px-4 py-3 border-b border-gray-300 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                </div>
                <div class="flex items-center space-x-2">
                    <input type="checkbox" id="remember" class="accent-teal-600" />
                    <label for="remember" class="text-sm font-medium text-gray-700">Remember Me!</label>
                </div>
                <div>
                    <button type="submit"
                        class="w-full py-2 px-6 border border-teal-600 text-teal-600 rounded-full hover:bg-teal-600 hover:text-white transition">Submit</button>
                </div>
                <p class="text-sm text-center text-gray-600">
                    Don't have an account?
                    <a href="#" class="text-teal-600 font-medium hover:underline">Register Here</a>
                </p>
            </form>
        </div>
    </div> --}}

    <div class="container shadow-lg">
        <!-- Header Kembali -->
        <div>
            <a href="{{ route('home') }}" class="text-blue-600 hover:underline">&larr; Kembali ke Home</a>
        </div>
        <input type="checkbox" id="flip" />
        <div class="cover">
            <div class="front">
                <img src="{{ asset('img/evnt.jpg') }}" alt="" />
                <div class="text">
                    <span class="text-1">Every new friend is a <br />
                        new adventure</span>
                    <span class="text-2">Let's get connected</span>
                </div>
            </div>
            <div class="back">
                <img class="backImg" src="{{ asset('img/evnt2.jpg') }}" alt="" />
                <div class="text">
                    <span class="text-1">Complete miles of journey <br />
                        with one step</span>
                    <span class="text-2">Let's get started</span>
                </div>
            </div>
        </div>

        <div class="forms">
            <div class="form-content">
                <div class="login-form">
                    <div class="title">Login</div>
                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="input-boxes">
                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="email" placeholder="Enter your email" id="email" name="email"
                                    required />
                            </div>
                            <div class="input-box">
                                <i class="fas fa-lock"></i>
                                <input type="password" placeholder="Enter your password" id="password" name="password"
                                    required />
                            </div>
                            <div class="text"><a href="#">Forgot password?</a></div>
                            <div class="button input-box">
                                <input type="submit" value="Submit" />
                            </div>
                            <div class="text sign-up-text">Don't have an account? <label for="flip">Signup
                                    now</label></div>
                        </div>
                    </form>
                </div>
                <div class="signup-form">
                    <div class="title">Signup</div>
                    <form method="POST" action="{{ route('register') }}">
                        @csrf
                        <div class="input-boxes">
                            <div class="input-box">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="Enter your name"
                                    required />
                            </div>
                            <div class="input-box">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="Enter your email"
                                    required />
                            </div>
                            <div class="input-box">
                                <i class="fas fa-phone"></i>
                                <input type="number" id="phone_number" name="phone_number" placeholder="Enter phone number"
                                    required />
                            </div>
                            <input type="text" id="role" name="role" value="Member" hidden />
                            <div class="flex space-x-4">
                                <div class="input-box flex-1 mr-2">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" placeholder="Enter your password" id="password" name="password"
                                        required style="font-size: 0.85rem;" />
                                </div>
                                <div class="input-box flex-1 ml-2">
                                    <i class="fas fa-lock"></i>
                                    <input type="password" id="password_confirmation" name="password_confirmation"
                                        placeholder="Confirm Password" required style="font-size: 0.85rem;" />
                                </div>
                            </div>
                            <div class="button input-box">
                                <input type="submit" value="Submit" />
                            </div>
                            <div class="text sign-up-text">Already have an account? <label for="flip">Login
                                    now</label>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
