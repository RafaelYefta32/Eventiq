@extends('layouts.layout')

@section('content')
    <section class="bg-gray-50 dark:bg-gray-900 p-3 sm:p-5 mt-5 ">
        <div class="mx-auto max-w-screen-xl px-4 lg:px-12">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">Dashboard</h1>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-4">
                <!-- Card 1 (Total Users) -->
                <div
                    class="border border-gray-300 rounded-lg shadow-md h-28 flex items-center p-6 bg-white dark:bg-gray-800">
                    <div class="mr-4 text-blue-500">
                        <svg class="w-14 h-14 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M12 12c2.7614 0 5-2.2386 5-5s-2.2386-5-5-5-5 2.23858-5 5 2.2386 5 5 5Zm0 2c-4.4183 0-8 2.0147-8 4.5V21h16v-2.5c0-2.4853-3.5817-4.5-8-4.5Z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-base text-gray-500 dark:text-white">User</h5>
                        <p class="font-bold text-gray-700 dark:text-gray-400">{{ $data['totalUsers'] }}</p>
                    </div>
                </div>

                <!-- Card 2 (Total Event) -->
                <div
                    class="border border-gray-300 rounded-lg shadow-md h-28 flex items-center p-6 bg-white dark:bg-gray-800">
                    <div class="mr-4 text-green-500">
                        <svg class="w-14 h-14 text-green-500" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd"
                                d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-base text-gray-500 dark:text-white">Event</h5>
                        <p class="font-bold text-gray-700 dark:text-gray-400">{{ $data['totalEvents'] }}</p>
                    </div>
                </div>

                <!-- Card 3 (New Users) -->
                <div
                    class="border border-gray-300 rounded-lg shadow-md h-28 flex items-center p-6 bg-white dark:bg-gray-800">
                    <div class="mr-4 text-orange-500">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-14 h-14">
                            <path
                                d="M5.25 6.375a4.125 4.125 0 1 1 8.25 0 4.125 4.125 0 0 1-8.25 0ZM2.25 19.125a7.125 7.125 0 0 1 14.25 0v.003l-.001.119a.75.75 0 0 1-.363.63 13.067 13.067 0 0 1-6.761 1.873c-2.472 0-4.786-.684-6.76-1.873a.75.75 0 0 1-.364-.63l-.001-.122ZM18.75 7.5a.75.75 0 0 0-1.5 0v2.25H15a.75.75 0 0 0 0 1.5h2.25v2.25a.75.75 0 0 0 1.5 0v-2.25H21a.75.75 0 0 0 0-1.5h-2.25V7.5Z" />
                        </svg>
                    </div>
                    <div>
                        <h5 class="mb-1 text-base text-gray-500 dark:text-white">New User</h5>
                        <p class="font-bold text-gray-700 dark:text-gray-400">{{ $data['recentUsersCount'] }}</p>
                    </div>
                </div>
            </div>


            <div class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-md">
                <h1 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Daftar Pengguna Terbaru</h1>
                <div class="relative overflow-x-auto">
                    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
                        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                            <tr>
                                <th scope="col" class="px-6 py-3">No</th>
                                <th scope="col" class="px-6 py-3">Nik</th>
                                <th scope="col" class="px-6 py-3">Nama</th>
                                <th scope="col" class="px-6 py-3">Role</th>
                                <th scope="col" class="px-6 py-3">Dibuat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data['recentUsers'] as $user)
                                <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700 border-gray-200">
                                    <td class="px-6 py-3">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-3">{{ $user['name'] }}</td>
                                    <td class="px-6 py-3 ">{{ $user['email'] }}</td>
                                    <td class="px-6 py-3">{{ $user['role'] }}</td>
                                    <td class="px-6 py-3">{{ $user['createdAt'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
@endsection
