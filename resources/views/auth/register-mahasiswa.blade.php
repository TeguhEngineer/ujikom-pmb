<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pendaftaran Mahasiswa Baru - {{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans text-gray-900 antialiased bg-gradient-to-br from-indigo-50 via-white to-blue-50">
    <div class="min-h-screen py-8 px-4 sm:px-6 lg:px-8">
        <!-- Header -->
        <div class="max-w-5xl mx-auto mb-8">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-4">
                    <a href="/" class="flex items-center justify-center w-16 h-16 rounded-full bg-gradient-to-br from-blue-600 to-indigo-700 shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.84L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.84l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                        </svg>
                    </a>
                    <div>
                        <h1 class="text-3xl font-bold text-gray-800">Pendaftaran Mahasiswa Baru</h1>
                        <p class="text-sm text-gray-600 mt-1">Silakan lengkapi data diri Anda dengan benar</p>
                    </div>
                </div>
                <a href="{{ route('login') }}" 
                   class="text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                    Sudah punya akun? Login
                </a>
            </div>
        </div>

        <!-- Form Container -->
        <div class="max-w-5xl mx-auto">
            <div class="bg-white shadow-xl rounded-2xl overflow-hidden">
                @if (session('error'))
                    <div class="mx-6 mt-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                            </svg>
                            {{ session('error') }}
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.mahasiswa.store') }}" class="p-8" id="registerForm">
                    @csrf

                    <!-- Section: Data Pribadi -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 font-bold mr-3">
                                1
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Data Pribadi</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- NIK -->
                            <div>
                                <x-input-label for="nik" value="NIK" required />
                                <x-text-input id="nik" class="block mt-1 w-full" type="text" name="nik" :value="old('nik')" 
                                    required maxlength="16" placeholder="16 digit NIK" />
                                <x-input-error :messages="$errors->get('nik')" class="mt-2" />
                            </div>

                            <!-- Nama Lengkap -->
                            <div>
                                <x-input-label for="nama_lengkap" value="Nama Lengkap" required />
                                <x-text-input id="nama_lengkap" class="block mt-1 w-full" type="text" name="nama_lengkap" 
                                    :value="old('nama_lengkap')" required autofocus />
                                <x-input-error :messages="$errors->get('nama_lengkap')" class="mt-2" />
                            </div>

                            <!-- Tempat Lahir -->
                            <div>
                                <x-input-label for="tempat_lahir" value="Tempat Lahir" required />
                                <x-text-input id="tempat_lahir" class="block mt-1 w-full" type="text" name="tempat_lahir" 
                                    :value="old('tempat_lahir')" required />
                                <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-2" />
                            </div>

                            <!-- Tanggal Lahir -->
                            <div>
                                <x-input-label for="tanggal_lahir" value="Tanggal Lahir" required />
                                <x-text-input id="tanggal_lahir" class="block mt-1 w-full" type="date" name="tanggal_lahir" 
                                    :value="old('tanggal_lahir')" required />
                                <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
                            </div>

                            <!-- Jenis Kelamin -->
                            <div>
                                <x-input-label for="jenis_kelamin" value="Jenis Kelamin" required />
                                <select id="jenis_kelamin" name="jenis_kelamin" required
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Pilih --</option>
                                    <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
                            </div>

                            <!-- Agama -->
                            <div>
                                <x-input-label for="agama" value="Agama" required />
                                <select id="agama" name="agama" required
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Pilih --</option>
                                    <option value="Islam" {{ old('agama') == 'Islam' ? 'selected' : '' }}>Islam</option>
                                    <option value="Kristen" {{ old('agama') == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                                    <option value="Katolik" {{ old('agama') == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                                    <option value="Hindu" {{ old('agama') == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                                    <option value="Buddha" {{ old('agama') == 'Buddha' ? 'selected' : '' }}>Buddha</option>
                                    <option value="Konghucu" {{ old('agama') == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                                </select>
                                <x-input-error :messages="$errors->get('agama')" class="mt-2" />
                            </div>

                            <!-- No HP -->
                            <div class="md:col-span-2">
                                <x-input-label for="no_hp" value="No HP/WhatsApp" required />
                                <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" 
                                    :value="old('no_hp')" required placeholder="08xxxxxxxxxx" />
                                <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
                            </div>

                            <!-- Alamat -->
                            <div class="md:col-span-2">
                                <x-input-label for="alamat" value="Alamat Lengkap" required />
                                <textarea id="alamat" name="alamat" rows="3" required
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('alamat') }}</textarea>
                                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-8"></div>

                    <!-- Section: Data Pendidikan -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 font-bold mr-3">
                                2
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Data Pendidikan</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Nama Sekolah -->
                            <div>
                                <x-input-label for="nama_sekolah" value="Nama Sekolah Asal" />
                                <x-text-input id="nama_sekolah" class="block mt-1 w-full" type="text" name="nama_sekolah" 
                                    :value="old('nama_sekolah')" placeholder="SMA/SMK/MA" />
                                <x-input-error :messages="$errors->get('nama_sekolah')" class="mt-2" />
                            </div>

                            <!-- Tahun Lulusan -->
                            <div>
                                <x-input-label for="lulusan_tahun" value="Tahun Lulusan" required />
                                <x-text-input id="lulusan_tahun" class="block mt-1 w-full" type="number" name="lulusan_tahun" 
                                    :value="old('lulusan_tahun', date('Y'))" required min="1900" :max="date('Y') + 1" />
                                <x-input-error :messages="$errors->get('lulusan_tahun')" class="mt-2" />
                            </div>

                            <!-- Program Studi -->
                            <div class="md:col-span-2">
                                <x-input-label for="program_studi_id" value="Program Studi yang Dipilih" required />
                                <select id="program_studi_id" name="program_studi_id" required
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option value="">-- Pilih Program Studi --</option>
                                    @foreach($programStudis as $prodi)
                                        <option value="{{ $prodi->id }}" {{ old('program_studi_id') == $prodi->id ? 'selected' : '' }}>
                                            {{ $prodi->nama_program_studi }} - {{ $prodi->fakultas->nama_fakultas }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('program_studi_id')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-8"></div>

                    <!-- Section: Akun Login -->
                    <div class="mb-8">
                        <div class="flex items-center mb-6">
                            <div class="flex items-center justify-center w-10 h-10 rounded-full bg-indigo-100 text-indigo-600 font-bold mr-3">
                                3
                            </div>
                            <h3 class="text-xl font-semibold text-gray-800">Akun Login</h3>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Email -->
                            <div class="md:col-span-2">
                                <x-input-label for="email" value="Email" required />
                                <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
                                <p class="text-xs text-gray-500 mt-1">Email akan digunakan untuk login</p>
                                <x-input-error :messages="$errors->get('email')" class="mt-2" />
                            </div>

                            <!-- Password -->
                            <div>
                                <x-input-label for="password" value="Password" required />
                                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                                <x-input-error :messages="$errors->get('password')" class="mt-2" />
                            </div>

                            <!-- Konfirmasi Password -->
                            <div>
                                <x-input-label for="password_confirmation" value="Konfirmasi Password" required />
                                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="flex items-center justify-end pt-6 border-t border-gray-200">
                        <a href="{{ route('login') }}" 
                           class="text-sm text-gray-600 hover:text-gray-900 underline mr-4">
                            Sudah punya akun? Login
                        </a>
                        <button type="submit" 
                                class="inline-flex items-center px-8 py-3 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>

            <!-- Footer Info -->
            <div class="mt-6 text-center text-sm text-gray-600">
                <p>Dengan mendaftar, Anda menyetujui syarat dan ketentuan yang berlaku</p>
            </div>
        </div>
    </div>

    <script>
        // Prevent double submit
        const form = document.getElementById('registerForm');
        const submitButton = form.querySelector('button[type="submit"]');
        let isSubmitting = false;

        form.addEventListener('submit', function(e) {
            if (isSubmitting) {
                e.preventDefault();
                return false;
            }

            isSubmitting = true;
            submitButton.disabled = true;
            submitButton.innerHTML = '<svg class="animate-spin h-5 w-5 mr-2 inline" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Memproses...';
        });
    </script>
</body>

</html>
