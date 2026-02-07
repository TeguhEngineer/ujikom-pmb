<x-guest-layout>
    <div class="mb-4 text-center">
        <h2 class="text-2xl font-bold text-gray-800">Pendaftaran Mahasiswa Baru</h2>
        <p class="text-sm text-gray-600 mt-1">Silakan lengkapi data diri Anda</p>
    </div>

    @if (session('error'))
        <div class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
            {{ session('error') }}
        </div>
    @endif

    <form method="POST" action="{{ route('register.mahasiswa.store') }}" class="space-y-4">
        @csrf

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

        <!-- Email -->
        <div>
            <x-input-label for="email" value="Email" required />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="password" value="Password" required />
                <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                <p class="text-xs text-gray-500 mt-1">Minimal 8 karakter</p>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Konfirmasi Password" required />
                <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
            </div>
        </div>

        <!-- Tempat & Tanggal Lahir -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="tempat_lahir" value="Tempat Lahir" required />
                <x-text-input id="tempat_lahir" class="block mt-1 w-full" type="text" name="tempat_lahir" 
                    :value="old('tempat_lahir')" required />
                <x-input-error :messages="$errors->get('tempat_lahir')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="tanggal_lahir" value="Tanggal Lahir" required />
                <x-text-input id="tanggal_lahir" class="block mt-1 w-full" type="date" name="tanggal_lahir" 
                    :value="old('tanggal_lahir')" required />
                <x-input-error :messages="$errors->get('tanggal_lahir')" class="mt-2" />
            </div>
        </div>

        <!-- Jenis Kelamin & Agama -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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
        </div>

        <!-- Alamat -->
        <div>
            <x-input-label for="alamat" value="Alamat Lengkap" required />
            <textarea id="alamat" name="alamat" rows="3" required
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('alamat') }}</textarea>
            <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
        </div>

        <!-- No HP -->
        <div>
            <x-input-label for="no_hp" value="No HP/WhatsApp" required />
            <x-text-input id="no_hp" class="block mt-1 w-full" type="text" name="no_hp" 
                :value="old('no_hp')" required placeholder="08xxxxxxxxxx" />
            <x-input-error :messages="$errors->get('no_hp')" class="mt-2" />
        </div>

        <!-- Nama Sekolah & Tahun Lulusan -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <x-input-label for="nama_sekolah" value="Nama Sekolah Asal" />
                <x-text-input id="nama_sekolah" class="block mt-1 w-full" type="text" name="nama_sekolah" 
                    :value="old('nama_sekolah')" placeholder="SMA/SMK/MA" />
                <x-input-error :messages="$errors->get('nama_sekolah')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="lulusan_tahun" value="Tahun Lulusan" required />
                <x-text-input id="lulusan_tahun" class="block mt-1 w-full" type="number" name="lulusan_tahun" 
                    :value="old('lulusan_tahun', date('Y'))" required min="1900" :max="date('Y') + 1" />
                <x-input-error :messages="$errors->get('lulusan_tahun')" class="mt-2" />
            </div>
        </div>

        <!-- Program Studi -->
        <div>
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

        <div class="flex items-center justify-between mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                href="{{ route('login') }}">
                Sudah punya akun? Login
            </a>

            <x-primary-button class="ms-4">
                Daftar Sekarang
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
