<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-money text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Pembayaran Pendaftaran</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Pembayaran</span>
        </div>
    </x-slot>

    @if (session('success'))
        <div class="mb-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if (session('error'))
        <div class="mb-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Informasi Pendaftaran -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-lg shadow-md p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fi fi-rs-info text-blue-600 mr-2"></i>Informasi Pendaftaran
                </h3>
                
                <div class="space-y-3">
                    <div>
                        <p class="text-xs text-gray-500">Kode Pendaftaran</p>
                        <p class="font-semibold text-blue-600">{{ $calonMahasiswa->kode_pendaftaran }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Nama Lengkap</p>
                        <p class="font-medium text-gray-900">{{ $calonMahasiswa->nama_lengkap }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Program Studi</p>
                        <p class="font-medium text-gray-900">{{ $calonMahasiswa->programStudi->nama_program_studi }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Fakultas</p>
                        <p class="font-medium text-gray-900">{{ $calonMahasiswa->programStudi->fakultas->nama_fakultas }}</p>
                    </div>
                    <div class="pt-3 border-t">
                        <p class="text-xs text-gray-500">Jumlah Pembayaran</p>
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($jumlahPembayaran, 0, ',', '.') }}</p>
                    </div>
                </div>
            </div>

            <!-- Panduan Pembayaran -->
            <div class="bg-blue-50 rounded-lg p-4 mt-4">
                <h4 class="font-semibold text-blue-900 mb-2 text-sm">
                    <i class="fi fi-rs-bulb text-blue-600 mr-1"></i>Panduan Pembayaran
                </h4>
                <ol class="text-xs text-blue-800 space-y-1 list-decimal list-inside">
                    <li>Transfer ke rekening yang tertera</li>
                    <li>Simpan bukti transfer</li>
                    <li>Upload bukti pembayaran di form sebelah</li>
                    <li>Tunggu konfirmasi dari admin</li>
                </ol>
            </div>

            <!-- Rekening Tujuan -->
            <div class="bg-white rounded-lg shadow-md p-4 mt-4">
                <h4 class="font-semibold text-gray-800 mb-3 text-sm">
                    <i class="fi fi-rs-bank text-blue-600 mr-1"></i>Rekening Tujuan
                </h4>
                <div class="space-y-2 text-sm">
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500">Bank BCA</p>
                        <p class="font-bold text-gray-900">1234567890</p>
                        <p class="text-xs text-gray-600">a.n. Universitas ABC</p>
                    </div>
                    <div class="bg-gray-50 p-3 rounded">
                        <p class="text-xs text-gray-500">Bank Mandiri</p>
                        <p class="font-bold text-gray-900">0987654321</p>
                        <p class="text-xs text-gray-600">a.n. Universitas ABC</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Pembayaran / Status -->
        <div class="lg:col-span-2">
            @if($pembayaran)
                <!-- Status Pembayaran -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fi fi-rs-receipt text-blue-600 mr-2"></i>Status Pembayaran
                    </h3>

                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="text-center mb-6">
                            <p class="text-sm text-gray-600 mb-2">Kode Pembayaran</p>
                            <p class="text-2xl font-bold text-blue-600">{{ $pembayaran->kode_pembayaran }}</p>
                        </div>

                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-xs text-gray-500">Jumlah Pembayaran</p>
                                <p class="font-semibold text-gray-900">Rp {{ number_format($pembayaran->jumlah_pembayaran, 0, ',', '.') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Metode Pembayaran</p>
                                <p class="font-semibold text-gray-900">{{ $pembayaran->metode_pembayaran }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Tanggal Upload</p>
                                <p class="font-semibold text-gray-900">{{ $pembayaran->tanggal_pembayaran->format('d/m/Y H:i') }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Status</p>
                                @if($pembayaran->status_pembayaran === 'lunas')
                                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                        ✓ Lunas
                                    </span>
                                @elseif($pembayaran->status_pembayaran === 'gagal')
                                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                        ✗ Ditolak
                                    </span>
                                @else
                                    <span class="inline-block px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                        ⏳ Pending
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Bukti Pembayaran -->
                        <div class="border-t pt-4">
                            <p class="text-sm font-medium text-gray-700 mb-2">Bukti Pembayaran:</p>
                            @if($pembayaran->bukti_pembayaran)
                                @php
                                    $extension = pathinfo($pembayaran->bukti_pembayaran, PATHINFO_EXTENSION);
                                @endphp
                                
                                @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                                    <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" 
                                         alt="Bukti Pembayaran" 
                                         class="max-w-full h-auto rounded border">
                                @else
                                    <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" 
                                       target="_blank"
                                       class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                                        <i class="fi fi-rs-download mr-2"></i>Download Bukti Pembayaran (PDF)
                                    </a>
                                @endif
                            @endif
                        </div>

                        @if($pembayaran->status_pembayaran === 'pending')
                            <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded p-4">
                                <p class="text-sm text-yellow-800">
                                    <i class="fi fi-rs-info mr-1"></i>
                                    Pembayaran Anda sedang dalam proses verifikasi oleh admin. Mohon tunggu konfirmasi.
                                </p>
                            </div>
                        @elseif($pembayaran->status_pembayaran === 'lunas')
                            <div class="mt-6 bg-green-50 border border-green-200 rounded p-4">
                                <p class="text-sm text-green-800">
                                    <i class="fi fi-rs-check-circle mr-1"></i>
                                    Selamat! Pembayaran Anda telah dikonfirmasi. Terima kasih.
                                </p>
                            </div>
                        @elseif($pembayaran->status_pembayaran === 'gagal')
                            <div class="mt-6 bg-red-50 border border-red-200 rounded p-4">
                                <p class="text-sm text-red-800 mb-2">
                                    <i class="fi fi-rs-cross-circle mr-1"></i>
                                    Pembayaran Anda ditolak.
                                </p>
                                @if($pembayaran->keterangan)
                                    <p class="text-sm text-red-700">
                                        <strong>Alasan:</strong> {{ $pembayaran->keterangan }}
                                    </p>
                                @endif
                                <p class="text-sm text-red-800 mt-2">
                                    Silakan upload ulang bukti pembayaran yang benar.
                                </p>
                            </div>
                        @endif
                    </div>
                </div>
            @else
                <!-- Form Upload Pembayaran -->
                <div class="bg-white rounded-lg shadow-md p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        <i class="fi fi-rs-upload text-blue-600 mr-2"></i>Upload Bukti Pembayaran
                    </h3>

                    <form action="{{ route('pembayaran.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Metode Pembayaran -->
                        <div class="mb-4">
                            <x-input-label for="metode_pembayaran" value="Metode Pembayaran" required />
                            <select id="metode_pembayaran" name="metode_pembayaran" required
                                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                <option value="">-- Pilih Metode Pembayaran --</option>
                                <option value="Transfer Bank BCA" {{ old('metode_pembayaran') == 'Transfer Bank BCA' ? 'selected' : '' }}>Transfer Bank BCA</option>
                                <option value="Transfer Bank Mandiri" {{ old('metode_pembayaran') == 'Transfer Bank Mandiri' ? 'selected' : '' }}>Transfer Bank Mandiri</option>
                                <option value="Transfer Bank BNI" {{ old('metode_pembayaran') == 'Transfer Bank BNI' ? 'selected' : '' }}>Transfer Bank BNI</option>
                                <option value="Transfer Bank BRI" {{ old('metode_pembayaran') == 'Transfer Bank BRI' ? 'selected' : '' }}>Transfer Bank BRI</option>
                                <option value="Virtual Account" {{ old('metode_pembayaran') == 'Virtual Account' ? 'selected' : '' }}>Virtual Account</option>
                            </select>
                            <x-input-error :messages="$errors->get('metode_pembayaran')" class="mt-2" />
                        </div>

                        <!-- Upload Bukti -->
                        <div class="mb-4">
                            <x-input-label for="bukti_pembayaran" value="Bukti Pembayaran" required />
                            <input type="file" 
                                   id="bukti_pembayaran" 
                                   name="bukti_pembayaran" 
                                   accept=".pdf,.jpg,.jpeg,.png"
                                   required
                                   class="block mt-1 w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <p class="mt-1 text-xs text-gray-500">Format: PDF, JPG, JPEG, PNG (Max: 2MB)</p>
                            <x-input-error :messages="$errors->get('bukti_pembayaran')" class="mt-2" />
                        </div>

                        <!-- Preview -->
                        <div id="preview" class="mb-4 hidden">
                            <p class="text-sm font-medium text-gray-700 mb-2">Preview:</p>
                            <img id="preview-image" src="" alt="Preview" class="max-w-full h-auto rounded border">
                        </div>

                        <!-- Info -->
                        <div class="bg-blue-50 border border-blue-200 rounded p-4 mb-4">
                            <p class="text-sm text-blue-800">
                                <i class="fi fi-rs-info mr-1"></i>
                                Pastikan bukti pembayaran yang Anda upload jelas dan sesuai dengan jumlah yang tertera.
                            </p>
                        </div>

                        <!-- Submit Button -->
                        <div class="flex justify-end">
                            <button type="submit" 
                                    class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                <i class="fi fi-rs-upload mr-2"></i>Upload Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
    <script>
        // Preview image before upload
        document.getElementById('bukti_pembayaran').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                const preview = document.getElementById('preview');
                const previewImage = document.getElementById('preview-image');
                
                if (file.type.startsWith('image/')) {
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        preview.classList.remove('hidden');
                    }
                    reader.readAsDataURL(file);
                } else {
                    preview.classList.add('hidden');
                }
            }
        });
    </script>
    @endpush
</x-app-layout>
