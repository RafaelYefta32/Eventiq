@extends('layouts.layout')

@section('content')
    <main class="flex-1 overflow-y-auto p-6">
        <!-- Daftar Peserta -->
        <div class="mt-10 bg-white rounded-lg shadow p-6">
            <h3 class="text-xl font-semibold mb-4">Daftar Hadir Peserta</h3>
            <h3 class="text-xl font-semibold mb-4">Event: {{ $datas['title'] }}</h3>
            @if (isset($datas['title_sesi']))
                <h3 class="text-lg font-semibold mb-4">Sesi: {{ $datas['title_sesi'] }}</h3>
            @endif
            <table class="w-full table-auto text-sm">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="p-2 text-left">#</th>
                        <th class="p-2 text-left">Nama</th>
                        <th class="p-2 text-left">Email</th>
                        <th class="p-2 text-left">Status Upload</th>
                        <th class="p-2 text-left">Upload Sertifikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($datas['attendance'] as $index => $data)
                        @php
                            $uploadedFile = $data['registration']['certificate']
                                ?? (is_array($data['attendance'] ?? null) && isset($data['attendance']['certificate'])
                                    ? $data['attendance']['certificate']
                                    : null);
                            $isUploaded = !empty($uploadedFile);
                        @endphp
                        <tr class="border-b">
                            <td class="p-2">{{ $index + 1 }}</td>
                            <td class="p-2">{{ $data['user']['name'] }}</td>
                            <td class="p-2">{{ $data['user']['email'] }}</td>
                            <td class="p-2">
                                @if ($isUploaded)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        Sudah Diupload
                                    </span>
                                    <a href="{{ \App\Support\MediaUrl::url('sertifikat', $uploadedFile) }}" target="_blank"
                                        class="ml-2 text-blue-600 hover:underline text-xs font-medium">
                                        Lihat
                                    </a>
                                @elseif ($data['canUploadSertif'])
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        Sudah memenuhi syarat
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-600">
                                        Belum Memenuhi Syarat
                                    </span>
                                @endif
                            </td>
                            <td class="p-2">
                                @if ($data['canUploadSertif'])
                                    <button type="button" data-modal-target="upload{{ $data['registration']['_id'] }}"
                                        data-modal-toggle="upload{{ $data['registration']['_id'] }}"
                                        class="focus:outline-none text-white {{ $isUploaded ? 'bg-blue-600 hover:bg-blue-700 focus:ring-blue-300' : 'bg-green-700 hover:bg-green-800 focus:ring-green-300' }} focus:ring-4 font-medium rounded-lg text-sm px-4 py-2 me-2 mb-2">
                                        {{ $isUploaded ? 'Ganti Sertifikat' : 'Upload' }}
                                    </button>
                                @else
                                    <button type="button"
                                        class="focus:outline-none text-white bg-gray-400 cursor-not-allowed font-medium rounded-lg text-sm px-4 py-2 me-2 mb-2"
                                        disabled>Upload</button>
                                @endif
                            </td>
                        </tr>

                        <!-- Main modal -->
                        <div id="upload{{ $data['registration']['_id'] }}" tabindex="-1" aria-hidden="true"
                            class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-modal md:h-full">
                            <div class="relative p-4 w-full max-w-xl h-full md:h-auto">
                                <!-- Modal content -->
                                <div class="relative p-4 bg-white rounded-lg shadow dark:bg-gray-800 sm:p-5">
                                    <!-- Modal header -->
                                    <div class="flex justify-between mb-4 rounded-t sm:mb-5">
                                        <div class="text-lg text-gray-900 md:text-xl dark:text-white">
                                            <h3 class="font-semibold ">
                                                Upload Sertifikat
                                            </h3>
                                        </div>
                                        <div>
                                            <button type="button"
                                                class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm p-1.5 inline-flex dark:hover:bg-gray-600 dark:hover:text-white"
                                                data-modal-toggle="upload{{ $data['registration']['_id'] }}">
                                                <svg aria-hidden="true" class="w-5 h-5" fill="currentColor"
                                                    viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                                                    <path fill-rule="evenodd"
                                                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                        clip-rule="evenodd"></path>
                                                </svg>
                                                <span class="sr-only">Close modal</span>
                                            </button>
                                        </div>
                                    </div>
                                    <dl>
                                        <dt class="mb-2 font-semibold leading-none text-gray-900 dark:text-white">Upload
                                            Sertifikat
                                        </dt>
                                        <dd class="mb-4 font-light text-gray-500 sm:mb-5 dark:text-gray-400">
                                            <form method="POST"
                                                action="{{ route('panitia-attendance-upload', ['id' => $data['registration']['_id']]) }}"
                                                enctype="multipart/form-data">
                                                @csrf
                                                <div class="flex items-center justify-center w-full">
                                                    <label for="dropzone-file-{{ $data['registration']['_id'] }}"
                                                        class="flex flex-col items-center justify-center w-full h-64 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 dark:hover:bg-gray-800 dark:bg-gray-700 hover:bg-gray-100 dark:border-gray-600 dark:hover:border-gray-500"
                                                        id="dropzone-{{ $data['registration']['_id'] }}">
                                                        <div class="flex flex-col items-center justify-center pt-5 pb-6">
                                                            <svg class="w-8 h-8 mb-4 text-gray-500 dark:text-gray-400"
                                                                aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                                                fill="none" viewBox="0 0 20 16">
                                                                <path stroke="currentColor" stroke-linecap="round"
                                                                    stroke-linejoin="round" stroke-width="2"
                                                                    d="M13 13h3a3 3 0 0 0 0-6h-.025A5.56 5.56 0 0 0 16 6.5 5.5 5.5 0 0 0 5.207 5.021C5.137 5.017 5.071 5 5 5a4 4 0 0 0 0 8h2.167M10 15V6m0 0L8 8m2-2 2 2" />
                                                            </svg>
                                                            <p class="mb-2 text-sm text-gray-500 dark:text-gray-400"><span
                                                                    class="font-semibold">Click or drag file to
                                                                    upload</span></p>
                                                            <p class="text-xs text-gray-500 dark:text-gray-400">SVG, PNG,
                                                                JPG or GIF (MAX. 800x400px)</p>
                                                            <span id="file-name-{{ $data['registration']['_id'] }}"
                                                                class="block mt-2 text-sm text-green-600"></span>
                                                        </div>
                                                        <input id="dropzone-file-{{ $data['registration']['_id'] }}"
                                                            name="sertifikat" type="file" class="hidden" required
                                                            accept=".svg,.png,.jpg,.jpeg,.gif"
                                                            onchange="document.getElementById('file-name-{{ $data['registration']['_id'] }}').innerText = this.files.length > 0 ? this.files[0].name : '';">
                                                    </label>
                                                </div>
                                                <script>
                                                    document.addEventListener('DOMContentLoaded', function() {
                                                        const dropzone = document.getElementById('dropzone-{{ $data['registration']['_id'] }}');
                                                        const input = document.getElementById('dropzone-file-{{ $data['registration']['_id'] }}');
                                                        const fileName = document.getElementById('file-name-{{ $data['registration']['_id'] }}');

                                                        if (dropzone && input) {
                                                            dropzone.addEventListener('dragover', function(e) {
                                                                e.preventDefault();
                                                                dropzone.classList.add('border-green-500', 'bg-green-50');
                                                            });
                                                            dropzone.addEventListener('dragleave', function(e) {
                                                                e.preventDefault();
                                                                dropzone.classList.remove('border-green-500', 'bg-green-50');
                                                            });
                                                            dropzone.addEventListener('drop', function(e) {
                                                                e.preventDefault();
                                                                dropzone.classList.remove('border-green-500', 'bg-green-50');
                                                                if (e.dataTransfer.files.length > 0) {
                                                                    input.files = e.dataTransfer.files;
                                                                    fileName.innerText = e.dataTransfer.files[0].name;
                                                                }
                                                            });
                                                        }
                                                    });
                                                </script>
                                                <div class="mt-4 flex justify-end">
                                                    <button type="submit"
                                                        class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">Upload</button>
                                                </div>
                                            </form>
                                        </dd>
                                    </dl>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>


        </div>
    </main>
@endsection

@section('ExtraJS')
    <script>
        function updateFileName(input) {
            const fileName = input.files.length > 0 ? input.files[0].name : "Pilih file";
            document.getElementById("file-name").innerText = fileName;
        }
    </script>
@endsection
