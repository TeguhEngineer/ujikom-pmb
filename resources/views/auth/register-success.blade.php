<x-guest-layout>
    <div class="text-center">
        <div class="mb-6">
            <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100">
                <svg class="h-10 w-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
        </div>

        <h2 class="text-2xl font-bold text-gray-800 mb-2">Pendaftaran Berhasil!</h2>
        <p class="text-gray-600 mb-6">Terima kasih telah mendaftar sebagai calon mahasiswa baru</p>

        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <p class="text-sm text-gray-600 mb-2">Kode Pendaftaran Anda:</p>
            <p class="text-3xl font-bold text-blue-600 mb-4">{{ $calonMahasiswa->kode_pendaftaran }}</p>
            <p class="text-xs text-gray-500">Simpan kode ini untuk keperluan administrasi</p>
        </div>

        <div class="bg-gray-50 rounded-lg p-6 text-left mb-6">
            <h3 class="font-semibold text-gray-800 mb-4">Data Pendaftaran:</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-600">Nama:</span>
                    <span class="font-medium">{{ $calonMahasiswa->nama_lengkap }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">NIK:</span>
                    <span class="font-medium">{{ $calonMahasiswa->nik }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Email:</span>
                    <span class="font-medium">{{ $calonMahasiswa->email ?? '-' }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">No HP:</span>
                    <span class="font-medium">{{ $calonMahasiswa->no_hp }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Program Studi:</span>
                    <span class="font-medium">{{ $calonMahasiswa->programStudi->nama_program_studi }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-600">Fakultas:</span>
                    <span class="font-medium">{{ $calonMahasiswa->programStudi->fakultas->nama_fakultas }}</span>
                </div>
            </div>
        </div>

        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
            <p class="text-sm text-yellow-800">
                <strong>Langkah Selanjutnya:</strong><br>
                Silakan hubungi admin untuk informasi lebih lanjut mengenai proses seleksi dan pembayaran.
            </p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('login') }}" 
               class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Login
            </a>
            <a href="{{ route('register.mahasiswa') }}" 
               class="flex-1 inline-flex justify-center items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">
                Daftar Lagi
            </a>
        </div>
    </div>
</x-guest-layout>
