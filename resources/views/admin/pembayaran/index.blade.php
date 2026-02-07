<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-money text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Konfirmasi Pembayaran</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Pembayaran</span>
        </div>
    </x-slot>

    <div class="my-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <!-- Header with controls -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-2 flex-wrap">
                    <form action="{{ route('pembayaran-admin.index') }}" method="GET" class="flex items-center gap-2 flex-wrap">
                        <div>
                            <x-select-input name="per_page" id="per_page" onchange="this.form.submit()">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </x-select-input>
                        </div>

                        <div>
                            <x-select-input name="status" id="status" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="lunas" {{ request('status') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                <option value="gagal" {{ request('status') == 'gagal' ? 'selected' : '' }}>Gagal</option>
                            </x-select-input>
                        </div>

                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                                <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                </svg>
                            </div>
                            <x-text-input type="text" name="search" value="{{ request('search') }}"
                                placeholder="Cari pembayaran..." class="pl-10 w-60" />
                        </div>

                        <x-btn-primary type="submit" class="md:hidden">
                            <i class="fi fi-rs-search relative top-0.5"></i>
                        </x-btn-primary>
                    </form>
                </div>
            </div>
        </div>

        @if (session('success'))
            <div class="p-4">
                <x-toast-success>{{ session('success') }}</x-toast-success>
            </div>
        @endif

        @if (session('error'))
            <div class="p-4">
                <x-toast-danger>{{ session('error') }}</x-toast-danger>
            </div>
        @endif

        <!-- Table -->
        <div class="p-4">
            <div class="overflow-x-auto rounded-md">
                <table class="min-w-full text-left text-gray-500">
                    <thead class="bg-gray-100 text-sm text-gray-700 uppercase">
                        <tr>
                            <th scope="col" class="px-2 py-3 w-12 text-center">No.</th>
                            <th scope="col" class="p-3">Kode Pembayaran</th>
                            <th scope="col" class="p-3">Mahasiswa</th>
                            <th scope="col" class="p-3">Program Studi</th>
                            <th scope="col" class="p-3">Jumlah</th>
                            <th scope="col" class="p-3">Tanggal</th>
                            <th scope="col" class="p-3">Status</th>
                            <th scope="col" class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pembayarans as $data)
                            <tr class="bg-white text-gray-900 border-b hover:bg-gray-100">
                                <td class="px-2 py-3 text-center">{{ ++$i }}</td>
                                <td class="p-3">
                                    <span class="font-medium">{{ $data->kode_pembayaran }}</span>
                                </td>
                                <td class="p-3">
                                    <div>
                                        <div class="font-medium">{{ $data->calonMahasiswa->nama_lengkap }}</div>
                                        <div class="text-sm text-gray-500">{{ $data->calonMahasiswa->kode_pendaftaran }}</div>
                                    </div>
                                </td>
                                <td class="p-3">
                                    <span class="text-sm">{{ $data->programStudi->nama_program_studi }}</span>
                                </td>
                                <td class="p-3">
                                    <span class="font-medium text-green-600">Rp {{ number_format($data->jumlah_pembayaran, 0, ',', '.') }}</span>
                                </td>
                                <td class="p-3">
                                    <span class="text-sm">{{ $data->tanggal_pembayaran->format('d/m/Y H:i') }}</span>
                                </td>
                                <td class="p-3">
                                    @if($data->status_pembayaran === 'pending')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($data->status_pembayaran === 'lunas')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-green-100 text-green-800">Lunas</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-red-100 text-red-800">Gagal</span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <x-btn-primary data-modal-target="detailModal{{ $data->id }}" onclick="loadDetail({{ $data->id }})">
                                        <i class="fi fi-rs-eye leading-none relative top-0.5"></i>
                                    </x-btn-primary>
                                </td>
                            </tr>

                            <!-- Modal Detail -->
                            <div id="detailModal{{ $data->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto">
                                <div class="fixed inset-0 bg-black bg-opacity-60"></div>
                                <div class="flex items-center justify-center min-h-screen p-4">
                                    <div class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl mx-auto">
                                        <div class="flex justify-between items-center p-4 border-b">
                                            <h3 class="text-xl font-semibold text-gray-900">
                                                <i class="fi fi-rs-file-invoice-dollar text-sm mr-2"></i>Detail Pembayaran
                                            </h3>
                                            <button type="button" class="text-gray-400 hover:text-gray-500"
                                                data-modal-hide="detailModal{{ $data->id }}">
                                                <i class="fi fi-rs-cross-small text-xl"></i>
                                            </button>
                                        </div>

                                        <div class="p-4 space-y-4">
                                            <!-- Info Pembayaran -->
                                            <div class="grid grid-cols-2 gap-4">
                                                <div>
                                                    <label class="text-sm font-medium text-gray-700">Kode Pembayaran</label>
                                                    <p class="text-gray-900 font-medium">{{ $data->kode_pembayaran }}</p>
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-gray-700">Status</label>
                                                    <p>
                                                        @if($data->status_pembayaran === 'pending')
                                                            <span class="px-2.5 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                                        @elseif($data->status_pembayaran === 'lunas')
                                                            <span class="px-2.5 py-0.5 text-xs rounded-full bg-green-100 text-green-800">Lunas</span>
                                                        @else
                                                            <span class="px-2.5 py-0.5 text-xs rounded-full bg-red-100 text-red-800">Gagal</span>
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>

                                            <!-- Info Mahasiswa -->
                                            <div class="border-t pt-4">
                                                <h4 class="font-semibold text-gray-900 mb-2">Informasi Mahasiswa</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Nama Lengkap</label>
                                                        <p class="text-gray-900">{{ $data->calonMahasiswa->nama_lengkap }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Kode Pendaftaran</label>
                                                        <p class="text-gray-900">{{ $data->calonMahasiswa->kode_pendaftaran }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Program Studi</label>
                                                        <p class="text-gray-900">{{ $data->programStudi->nama_program_studi }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Email</label>
                                                        <p class="text-gray-900">{{ $data->calonMahasiswa->email }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Info Pembayaran Detail -->
                                            <div class="border-t pt-4">
                                                <h4 class="font-semibold text-gray-900 mb-2">Detail Pembayaran</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Jumlah Pembayaran</label>
                                                        <p class="text-gray-900 font-semibold text-green-600">Rp {{ number_format($data->jumlah_pembayaran, 0, ',', '.') }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Metode Pembayaran</label>
                                                        <p class="text-gray-900">{{ $data->metode_pembayaran }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-700">Tanggal Pembayaran</label>
                                                        <p class="text-gray-900">{{ $data->tanggal_pembayaran->format('d F Y, H:i') }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Bukti Pembayaran -->
                                            <div class="border-t pt-4">
                                                <h4 class="font-semibold text-gray-900 mb-2">Bukti Pembayaran</h4>
                                                @if($data->bukti_pembayaran)
                                                    @php
                                                        $extension = pathinfo($data->bukti_pembayaran, PATHINFO_EXTENSION);
                                                    @endphp
                                                    @if(in_array(strtolower($extension), ['jpg', 'jpeg', 'png']))
                                                        <img src="{{ asset('storage/' . $data->bukti_pembayaran) }}" 
                                                             alt="Bukti Pembayaran" 
                                                             class="w-full max-h-96 object-contain border rounded-lg">
                                                    @else
                                                        <a href="{{ asset('storage/' . $data->bukti_pembayaran) }}" 
                                                           target="_blank"
                                                           class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                                                            <i class="fi fi-rs-file-pdf mr-2"></i>
                                                            Lihat Bukti PDF
                                                        </a>
                                                    @endif
                                                @else
                                                    <p class="text-gray-500">Tidak ada bukti pembayaran</p>
                                                @endif
                                            </div>

                                            @if($data->keterangan)
                                                <div class="border-t pt-4">
                                                    <label class="text-sm font-medium text-gray-700">Keterangan</label>
                                                    <p class="text-gray-900">{{ $data->keterangan }}</p>
                                                </div>
                                            @endif

                                            <!-- Form Konfirmasi (hanya jika status pending) -->
                                            @if($data->status_pembayaran === 'pending')
                                                <div class="border-t pt-4">
                                                    <h4 class="font-semibold text-gray-900 mb-3">Konfirmasi Pembayaran</h4>
                                                    <form action="{{ route('pembayaran-admin.update', $data->id) }}" method="POST">
                                                        @csrf
                                                        @method('PUT')
                                                        
                                                        <div class="space-y-3">
                                                            <div>
                                                                <x-label for="status_pembayaran" required>Status Pembayaran</x-label>
                                                                <x-select-input class="w-full" name="status_pembayaran" required>
                                                                    <option value="">-- Pilih Status --</option>
                                                                    <option value="lunas">Lunas (Setujui)</option>
                                                                    <option value="gagal">Gagal (Tolak)</option>
                                                                </x-select-input>
                                                            </div>

                                                            <div>
                                                                <x-label for="keterangan">Keterangan (Opsional)</x-label>
                                                                <textarea name="keterangan" id="keterangan" rows="3"
                                                                    class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                                                    placeholder="Tambahkan keterangan jika diperlukan..."></textarea>
                                                            </div>

                                                            <div class="flex justify-end gap-2">
                                                                <x-btn-secondary type="button" data-modal-hide="detailModal{{ $data->id }}">
                                                                    Batal
                                                                </x-btn-secondary>
                                                                <x-btn-primary type="submit">
                                                                    Konfirmasi
                                                                </x-btn-primary>
                                                            </div>
                                                        </div>
                                                    </form>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-gray-500">
                                    <i class="fi fi-rs-inbox text-4xl mb-2"></i>
                                    <p>Tidak ada data pembayaran</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($pembayarans->hasPages())
                <div class="mt-4">
                    {{ $pembayarans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
