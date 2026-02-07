<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-bold text-gray-800">Dashboard</h2>
    </x-slot>

    @if(session('show_card') && session('calon_mahasiswa_id'))
        @php
            $calonMahasiswa = \App\Models\CalonMahasiswa::with('programStudi.fakultas')->find(session('calon_mahasiswa_id'));
        @endphp
        
        @if($calonMahasiswa)
            <!-- Kartu Pendaftaran -->
            <div class="mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg shadow-xl overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-white">
                                <i class="fi fi-rs-diploma text-3xl mr-2"></i>
                                Kartu Pendaftaran Mahasiswa Baru
                            </h3>
                            <button onclick="window.print()" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fi fi-rs-print mr-2"></i>Cetak
                            </button>
                        </div>
                        
                        <div class="bg-white rounded-lg p-6 text-gray-900">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Kode Pendaftaran -->
                                <div class="col-span-2 text-center border-b pb-4">
                                    <p class="text-sm text-gray-600 mb-1">Kode Pendaftaran</p>
                                    <p class="text-4xl font-bold text-blue-600">{{ $calonMahasiswa->kode_pendaftaran }}</p>
                                    <p class="text-sm text-gray-500 mt-2">Simpan kode ini untuk keperluan administrasi</p>
                                </div>

                                <!-- Data Pribadi -->
                                <div>
                                    <h4 class="font-semibold text-lg mb-3 text-blue-600">Data Pribadi</h4>
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-xs text-gray-500">NIK</p>
                                            <p class="font-medium">{{ $calonMahasiswa->nik }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Nama Lengkap</p>
                                            <p class="font-medium">{{ $calonMahasiswa->nama_lengkap }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                                            <p class="font-medium">{{ $calonMahasiswa->tempat_lahir }}, {{ $calonMahasiswa->tanggal_lahir->format('d F Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Jenis Kelamin</p>
                                            <p class="font-medium">{{ $calonMahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Program Studi & Kontak -->
                                <div>
                                    <h4 class="font-semibold text-lg mb-3 text-blue-600">Program Studi</h4>
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-xs text-gray-500">Program Studi</p>
                                            <p class="font-medium">{{ $calonMahasiswa->programStudi->nama_program_studi }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Fakultas</p>
                                            <p class="font-medium">{{ $calonMahasiswa->programStudi->fakultas->nama_fakultas }}</p>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-xs text-gray-500">Email</p>
                                            <p class="font-medium">{{ $calonMahasiswa->email }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">No HP</p>
                                            <p class="font-medium">{{ $calonMahasiswa->no_hp }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-span-2 text-center border-t pt-4 mt-4">
                                    <p class="text-sm text-gray-600 mb-2">Status Pendaftaran</p>
                                    @if($calonMahasiswa->status === 'diterima')
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-green-100 text-green-800">
                                            ✓ Diterima
                                        </span>
                                    @elseif($calonMahasiswa->status === 'ditolak')
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-red-100 text-red-800">
                                            ✗ Ditolak
                                        </span>
                                    @else
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            ⏳ Menunggu Verifikasi
                                        </span>
                                    @endif
                                    <p class="text-xs text-gray-500 mt-2">Pantau status pendaftaran Anda secara berkala</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Dashboard untuk User/Mahasiswa -->
    @if(Auth::user()->role === 'user')
        @php
            $calonMahasiswa = \App\Models\CalonMahasiswa::where('user_id', Auth::id())->with('programStudi.fakultas', 'pembayaran')->first();
        @endphp

        @if(!$calonMahasiswa)
            <!-- Data Pendaftaran Tidak Ditemukan -->
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-6 text-center">
                <i class="fi fi-rs-exclamation text-4xl text-yellow-600 mb-3"></i>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Data Pendaftaran Tidak Ditemukan</h3>
                <p class="text-gray-600 mb-4">Akun Anda belum terhubung dengan data pendaftaran mahasiswa.</p>
                <p class="text-sm text-gray-500">Silakan hubungi administrator jika Anda merasa ini adalah kesalahan.</p>
            </div>
        @else
            <!-- Notifikasi Pembayaran -->
            @if($calonMahasiswa->status === 'diterima')
                @php
                    $pembayaran = $calonMahasiswa->pembayaran;
                @endphp

                @if(!$pembayaran)
                    <!-- Belum bayar -->
                    <div class="mb-6 bg-yellow-50 border-l-4 border-yellow-400 p-4 rounded-r-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fi fi-rs-exclamation text-2xl text-yellow-600 mr-3"></i>
                                <div>
                                    <h3 class="text-lg font-semibold text-yellow-800">Silakan Lakukan Pembayaran</h3>
                                    <p class="text-sm text-yellow-700">Selamat! Anda diterima. Segera lakukan pembayaran pendaftaran sebesar <strong>Rp 500.000</strong></p>
                                </div>
                            </div>
                            <a href="{{ route('pembayaran.index') }}" 
                               class="px-6 py-2 bg-yellow-600 text-white rounded-lg hover:bg-yellow-700 transition-colors whitespace-nowrap">
                                <i class="fi fi-rs-money mr-2"></i>Bayar Sekarang
                            </a>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'pending')
                    <!-- Pembayaran pending -->
                    <div class="mb-6 bg-blue-50 border-l-4 border-blue-400 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fi fi-rs-info text-2xl text-blue-600 mr-3"></i>
                            <div>
                                <h3 class="text-lg font-semibold text-blue-800">Pembayaran Sedang Diverifikasi</h3>
                                <p class="text-sm text-blue-700">Bukti pembayaran Anda sedang dalam proses verifikasi oleh admin. Mohon tunggu konfirmasi.</p>
                            </div>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'lunas')
                    <!-- Pembayaran lunas -->
                    <div class="mb-6 bg-green-50 border-l-4 border-green-400 p-4 rounded-r-lg">
                        <div class="flex items-center">
                            <i class="fi fi-rs-check-circle text-2xl text-green-600 mr-3"></i>
                            <div>
                                <h3 class="text-lg font-semibold text-green-800">Pembayaran Lunas</h3>
                                <p class="text-sm text-green-700">Selamat! Pembayaran Anda telah dikonfirmasi. Terima kasih telah menyelesaikan pembayaran pendaftaran.</p>
                            </div>
                        </div>
                    </div>
                @elseif($pembayaran->status_pembayaran === 'gagal')
                    <!-- Pembayaran ditolak -->
                    <div class="mb-6 bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <i class="fi fi-rs-cross-circle text-2xl text-red-600 mr-3"></i>
                                <div>
                                    <h3 class="text-lg font-semibold text-red-800">Pembayaran Ditolak</h3>
                                    <p class="text-sm text-red-700">Mohon maaf, bukti pembayaran Anda ditolak. Silakan upload ulang bukti pembayaran yang benar.</p>
                                    @if($pembayaran->keterangan)
                                        <p class="text-sm text-red-600 mt-1"><strong>Alasan:</strong> {{ $pembayaran->keterangan }}</p>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('pembayaran.index') }}" 
                               class="px-6 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors whitespace-nowrap">
                                <i class="fi fi-rs-upload mr-2"></i>Upload Ulang
                            </a>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Kartu Pendaftaran Mahasiswa -->
            <div class="mb-6">
                <div class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-lg shadow-xl overflow-hidden">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-2xl font-bold text-white">
                                <i class="fi fi-rs-diploma text-3xl mr-2"></i>
                                Kartu Pendaftaran Mahasiswa Baru
                            </h3>
                            <button onclick="window.print()" class="bg-white text-blue-600 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors">
                                <i class="fi fi-rs-print mr-2"></i>Cetak
                            </button>
                        </div>
                        
                        <div class="bg-white rounded-lg p-6 text-gray-900">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Kode Pendaftaran -->
                                <div class="col-span-2 text-center border-b pb-4">
                                    <p class="text-sm text-gray-600 mb-1">Kode Pendaftaran</p>
                                    <p class="text-4xl font-bold text-blue-600">{{ $calonMahasiswa->kode_pendaftaran }}</p>
                                    <p class="text-sm text-gray-500 mt-2">Simpan kode ini untuk keperluan administrasi</p>
                                </div>

                                <!-- Data Pribadi -->
                                <div>
                                    <h4 class="font-semibold text-lg mb-3 text-blue-600">Data Pribadi</h4>
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-xs text-gray-500">NIK</p>
                                            <p class="font-medium">{{ $calonMahasiswa->nik }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Nama Lengkap</p>
                                            <p class="font-medium">{{ $calonMahasiswa->nama_lengkap }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Tempat, Tanggal Lahir</p>
                                            <p class="font-medium">{{ $calonMahasiswa->tempat_lahir }}, {{ $calonMahasiswa->tanggal_lahir->format('d F Y') }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Jenis Kelamin</p>
                                            <p class="font-medium">{{ $calonMahasiswa->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Program Studi & Kontak -->
                                <div>
                                    <h4 class="font-semibold text-lg mb-3 text-blue-600">Program Studi</h4>
                                    <div class="space-y-2">
                                        <div>
                                            <p class="text-xs text-gray-500">Program Studi</p>
                                            <p class="font-medium">{{ $calonMahasiswa->programStudi->nama_program_studi }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">Fakultas</p>
                                            <p class="font-medium">{{ $calonMahasiswa->programStudi->fakultas->nama_fakultas }}</p>
                                        </div>
                                        <div class="mt-4">
                                            <p class="text-xs text-gray-500">Email</p>
                                            <p class="font-medium">{{ $calonMahasiswa->email }}</p>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-500">No HP</p>
                                            <p class="font-medium">{{ $calonMahasiswa->no_hp }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Status -->
                                <div class="col-span-2 text-center border-t pt-4 mt-4">
                                    <p class="text-sm text-gray-600 mb-2">Status Pendaftaran</p>
                                    @if($calonMahasiswa->status === 'diterima')
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-green-100 text-green-800">
                                            ✓ Diterima
                                        </span>
                                        <p class="text-sm text-green-600 mt-2">Selamat! Anda diterima sebagai mahasiswa baru</p>
                                    @elseif($calonMahasiswa->status === 'ditolak')
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-red-100 text-red-800">
                                            ✗ Ditolak
                                        </span>
                                        <p class="text-sm text-red-600 mt-2">Mohon maaf, pendaftaran Anda belum dapat kami terima</p>
                                    @else
                                        <span class="inline-block px-6 py-2 text-lg font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            ⏳ Menunggu Verifikasi
                                        </span>
                                        <p class="text-sm text-gray-500 mt-2">Pendaftaran Anda sedang dalam proses verifikasi</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Panduan -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fi fi-rs-info text-blue-600 mr-2"></i>Panduan Pendaftaran
                    </h3>
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex items-start">
                            <span class="bg-blue-100 text-blue-600 rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5">1</span>
                            <p>Simpan kode pendaftaran Anda dengan baik</p>
                        </div>
                        <div class="flex items-start">
                            <span class="bg-blue-100 text-blue-600 rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5">2</span>
                            <p>Pantau status pendaftaran secara berkala di dashboard ini</p>
                        </div>
                        <div class="flex items-start">
                            <span class="bg-blue-100 text-blue-600 rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5">3</span>
                            <p>Jika diterima, Anda akan menerima informasi lebih lanjut via email</p>
                        </div>
                        <div class="flex items-start">
                            <span class="bg-blue-100 text-blue-600 rounded-full w-6 h-6 flex items-center justify-center mr-3 flex-shrink-0 mt-0.5">4</span>
                            <p>Cetak kartu pendaftaran untuk keperluan administrasi</p>
                        </div>
                    </div>
                </div>

                <!-- Kontak -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fi fi-rs-phone-call text-blue-600 mr-2"></i>Butuh Bantuan?
                    </h3>
                    <div class="space-y-3 text-sm text-gray-600">
                        <div class="flex items-center">
                            <i class="fi fi-rs-envelope text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-gray-500">Email</p>
                                <p class="font-medium">pmb@university.ac.id</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fi fi-rs-phone-call text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-gray-500">Telepon</p>
                                <p class="font-medium">(021) 1234-5678</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fi fi-brands-whatsapp text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-gray-500">WhatsApp</p>
                                <p class="font-medium">0812-3456-7890</p>
                            </div>
                        </div>
                        <div class="flex items-center">
                            <i class="fi fi-rs-clock text-blue-600 mr-3"></i>
                            <div>
                                <p class="text-xs text-gray-500">Jam Operasional</p>
                                <p class="font-medium">Senin - Jumat: 08.00 - 16.00 WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    @endif

    <!-- Statistics Cards (Admin Only) -->
    @if(Auth::user()->role === 'administrator')
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
            <!-- Total Pendaftar Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Pendaftar</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\CalonMahasiswa::count() }}</p>
                        </div>
                        <div class="bg-indigo-100 rounded-full p-3">
                            <i class="fi fi-rs-users text-2xl text-indigo-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-yellow-600">Pending: {{ \App\Models\CalonMahasiswa::where('status', 'pending')->count() }}</span>
                        <span class="mx-2 text-gray-400">|</span>
                        <span class="text-green-600">Diterima: {{ \App\Models\CalonMahasiswa::where('status', 'diterima')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Program Studi Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Program Studi</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\ProgramStudi::count() }}</p>
                        </div>
                        <div class="bg-green-100 rounded-full p-3">
                            <i class="fi fi-rs-graduation-cap text-2xl text-green-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-gray-500">{{ \App\Models\Fakultas::count() }} Fakultas</span>
                    </div>
                </div>
            </div>

            <!-- Total Pembayaran Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Pembayaran</p>
                            <p class="text-3xl font-bold text-gray-900 mt-2">{{ \App\Models\Pembayaran::count() }}</p>
                        </div>
                        <div class="bg-blue-100 rounded-full p-3">
                            <i class="fi fi-rs-file-invoice-dollar text-2xl text-blue-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-green-600">Lunas: {{ \App\Models\Pembayaran::where('status_pembayaran', 'lunas')->count() }}</span>
                        <span class="mx-2 text-gray-400">|</span>
                        <span class="text-yellow-600">Pending: {{ \App\Models\Pembayaran::where('status_pembayaran', 'pending')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Total Pendapatan Card -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-gray-600">Total Pendapatan</p>
                            <p class="text-2xl font-bold text-gray-900 mt-2">Rp {{ number_format(\App\Models\Pembayaran::where('status_pembayaran', 'lunas')->sum('jumlah_pembayaran'), 0, ',', '.') }}</p>
                        </div>
                        <div class="bg-yellow-100 rounded-full p-3">
                            <i class="fi fi-rs-sack-dollar text-2xl text-yellow-600"></i>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center text-sm">
                        <span class="text-gray-500">Pembayaran lunas</span>
                    </div>
                </div>
            </div>
        </div>


        <!-- Recent Activity Section (Admin Only) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Pendaftaran -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Pendaftaran Terbaru</h3>
                </div>
                <div class="p-6">
                    @php
                        $recentPendaftaran = \App\Models\CalonMahasiswa::with('programStudi')->latest()->take(5)->get();
                    @endphp
                    
                    @if($recentPendaftaran->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentPendaftaran as $mahasiswa)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center">
                                            <i class="fi fi-rs-user text-indigo-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $mahasiswa->nama_lengkap }}</p>
                                            <p class="text-sm text-gray-500">{{ $mahasiswa->programStudi->nama_program_studi }}</p>
                                        </div>
                                    </div>
                                    @if($mahasiswa->status === 'pending')
                                        <span class="text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($mahasiswa->status === 'diterima')
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Diterima</span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">Ditolak</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('pendaftaran.index') }}" class="block mt-4 text-center text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                            Lihat Semua Pendaftaran →
                        </a>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fi fi-rs-users text-4xl mb-2"></i>
                            <p>Belum ada pendaftaran</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Recent Pembayaran -->
            <div class="bg-white rounded-lg shadow-md overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">Pembayaran Terbaru</h3>
                </div>
                <div class="p-6">
                    @php
                        $recentPembayaran = \App\Models\Pembayaran::with('calonMahasiswa')->latest()->take(5)->get();
                    @endphp
                    
                    @if($recentPembayaran->count() > 0)
                        <div class="space-y-4">
                            @foreach($recentPembayaran as $pembayaran)
                                <div class="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                                            <i class="fi fi-rs-money text-green-600"></i>
                                        </div>
                                        <div>
                                            <p class="font-medium text-gray-900">{{ $pembayaran->calonMahasiswa->nama_lengkap }}</p>
                                            <p class="text-sm text-gray-500">Rp {{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}</p>
                                        </div>
                                    </div>
                                    @if($pembayaran->status_pembayaran === 'pending')
                                        <span class="text-xs px-2 py-1 rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($pembayaran->status_pembayaran === 'lunas')
                                        <span class="text-xs px-2 py-1 rounded-full bg-green-100 text-green-800">Lunas</span>
                                    @else
                                        <span class="text-xs px-2 py-1 rounded-full bg-red-100 text-red-800">Gagal</span>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('pembayaran-admin.index') }}" class="block mt-4 text-center text-sm text-indigo-600 hover:text-indigo-800 font-medium">
                            Lihat Semua Pembayaran →
                        </a>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <i class="fi fi-rs-money text-4xl mb-2"></i>
                            <p>Belum ada pembayaran</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif

    @push('scripts')
    <script>
        // Update current time
        function updateTime() {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            const seconds = String(now.getSeconds()).padStart(2, '0');
            document.getElementById('current-time').textContent = `${hours}:${minutes}:${seconds}`;
        }
        
        updateTime();
        setInterval(updateTime, 1000);
    </script>
    @endpush
</x-app-layout>
