@extends('layouts.layout')

@section('content')
    <div class="min-h-screenbg-gray-100 p-6 mt-5">
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-2xl shadow-indigo-200 p-6">
            <h2 class="text-2xl font-bold mb-6">Profil Pengguna</h2>

            <!-- Foto Profil -->
            <div class="flex items-center mb-6">
                <img src="https://via.placeholder.com/100" alt="Foto Profil"
                    class="w-24 h-24 rounded-full mr-4 border-2 border-indigo-500">
                <div>
                    <h3 class="text-xl font-semibold">{{ $jwt_user['name'] }}</h3>
                    <p class="text-gray-500">{{ $jwt_user['email'] }}</p>
                </div>
            </div>

            <!-- Form Edit Profil -->
            <form class="space-y-4" method="POST" action="{{ route('profile-user-update', $jwt_user['_id']) }}">
                @csrf
                @method('PUT')
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                    <input type="text" value="{{ $jwt_user['name'] }}" id="name" name="name"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input type="email" value="{{ $jwt_user['email'] }}" id="email" name="email"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div>
                    <label for="phone_number" class="block text-sm font-medium text-gray-700">Phone Number</label>
                    <input type="number" value="{{ $jwt_user['phone_number'] }}" id="phone_number" name="phone_number"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div hidden>
                    <label for="role" class="block text-sm font-medium text-gray-700">Role</label>
                    <input type="text" value="{{ $jwt_user['role'] }}" id="role" name="role"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div hidden>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <input type="text" value="{{ $jwt_user['status'] }}" id="status" name="status"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                    <input type="password" placeholder="••••••••" id="password" name="password"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Password
                        Confirmation</label>
                    <input type="password" placeholder="••••••••" id="password_confirmation" name="password_confirmation"
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-indigo-500 focus:border-indigo-500" />
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-5 py-2 rounded-md hover:bg-indigo-700 transition">Simpan
                        Perubahan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('ExtraCSS')
    <style>
        input[type=number]::-webkit-outer-spin-button,
        input[type=number]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        /* Firefox */
        input[type=number] {
            appearance: textfield;
            -moz-appearance: textfield;
        }
    </style>
@endsection
