<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-users text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Pendaftaran Mahasiswa Baru</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Calon Mahasiswa</span>
        </div>
    </x-slot>

    <div class="my-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <!-- Header with controls -->
        <div class="p-4 border-b border-gray-200">
            <div class="flex items-center justify-between gap-4">
                <div class="flex items-center gap-2">
                    <form action="{{ route('pendaftaran.index') }}" method="GET" class="flex items-center gap-2">
                        <div>
                            <x-select-input name="per_page" id="per_page" onchange="this.form.submit()">
                                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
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
                                placeholder="Cari calon mahasiswa..." class="pl-10 w-60" />
                        </div>

                        <x-btn-primary type="submit" class="md:hidden">
                            <i class="fi fi-rs-search relative top-0.5"></i>
                        </x-btn-primary>
                    </form>
                </div>

                <button data-modal-target="addModal"
                    class="flex items-center py-2.5 px-2 md:py-2 border border-blue-600 text-blue-600 hover:bg-blue-600 hover:text-white transition-colors duration-300 rounded-md">
                    <i class="fi fi-rs-plus md:mr-2 leading-none relative top-0.5"></i>
                    <span class="hidden md:block">Tambah Pendaftar</span>
                </button>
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
                            <th scope="col" class="p-3">Kode</th>
                            <th scope="col" class="p-3">NIK</th>
                            <th scope="col" class="p-3">Nama Lengkap</th>
                            <th scope="col" class="p-3">Program Studi</th>
                            <th scope="col" class="p-3">No HP</th>
                            <th scope="col" class="p-3">Status</th>
                            <th scope="col" class="p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($calonMahasiswas as $data)
                            <tr class="bg-white text-gray-900 border-b hover:bg-gray-100">
                                <td class="px-2 py-3 text-center">{{ ++$i }}</td>
                                <td class="p-3">
                                    <span class="font-medium text-blue-600">{{ $data->kode_pendaftaran }}</span>
                                </td>
                                <td class="p-3">{{ $data->nik }}</td>
                                <td class="p-3">
                                    <div class="font-medium">{{ $data->nama_lengkap }}</div>
                                    <div class="text-sm text-gray-500">{{ $data->email }}</div>
                                </td>
                                <td class="p-3">
                                    <div class="text-sm">{{ $data->programStudi->nama_program_studi ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $data->programStudi->fakultas->nama_fakultas ?? '-' }}</div>
                                </td>
                                <td class="p-3">{{ $data->no_hp }}</td>
                                <td class="p-3">
                                    @if($data->status === 'diterima')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                            Diterima
                                        </span>
                                    @elseif($data->status === 'ditolak')
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                            Pending
                                        </span>
                                    @endif
                                </td>
                                <td class="p-3">
                                    <div class="flex items-center gap-2">
                                        <button data-modal-target="showModal{{ $data->id }}"
                                           class="px-2 py-1 bg-blue-500 text-white rounded hover:bg-blue-600">
                                            <i class="fi fi-rs-eye leading-none relative top-0.5"></i>
                                        </button>
                                        <x-btn-danger data-modal-target="deleteModal{{ $data->id }}">
                                            <i class="fi fi-rs-trash leading-none relative top-0.5"></i>
                                        </x-btn-danger>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Show Detail -->
                            <div id="showModal{{ $data->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto">
                                <div class="fixed inset-0 bg-black bg-opacity-60"></div>
                                <div class="flex items-center justify-center min-h-screen p-4">
                                    <div class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl mx-auto">
                                        <div class="flex justify-between items-center p-4 border-b">
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                <i class="fi fi-rs-user text-sm mr-2"></i>Detail Calon Mahasiswa
                                            </h3>
                                            <button type="button" class="text-gray-400 hover:text-gray-500"
                                                data-modal-hide="showModal{{ $data->id }}">
                                                <i class="fi fi-rs-cross-small text-xl"></i>
                                            </button>
                                        </div>

                                        <div class="p-6 space-y-4">
                                            <!-- Kode Pendaftaran & Status -->
                                            <div class="grid grid-cols-2 gap-4 pb-4 border-b">
                                                <div>
                                                    <label class="text-sm font-medium text-gray-500">Kode Pendaftaran</label>
                                                    <p class="text-lg font-bold text-blue-600">{{ $data->kode_pendaftaran }}</p>
                                                </div>
                                                <div>
                                                    <label class="text-sm font-medium text-gray-500">Status Pendaftaran</label>
                                                    <div class="mt-1">
                                                        @if($data->status === 'diterima')
                                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800">
                                                                Diterima
                                                            </span>
                                                        @elseif($data->status === 'ditolak')
                                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-800">
                                                                Ditolak
                                                            </span>
                                                        @else
                                                            <span class="px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                                Pending
                                                            </span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Data Pribadi -->
                                            <div>
                                                <h4 class="font-semibold text-gray-900 mb-3">Data Pribadi</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">NIK</label>
                                                        <p class="text-gray-900">{{ $data->nik }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Nama Lengkap</label>
                                                        <p class="text-gray-900 font-medium">{{ $data->nama_lengkap }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Tempat Lahir</label>
                                                        <p class="text-gray-900">{{ $data->tempat_lahir }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Tanggal Lahir</label>
                                                        <p class="text-gray-900">{{ $data->tanggal_lahir->format('d/m/Y') }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Jenis Kelamin</label>
                                                        <p class="text-gray-900">{{ $data->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Agama</label>
                                                        <p class="text-gray-900">{{ $data->agama }}</p>
                                                    </div>
                                                    <div class="col-span-2">
                                                        <label class="text-sm font-medium text-gray-500">Alamat</label>
                                                        <p class="text-gray-900">{{ $data->alamat }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Kontak -->
                                            <div>
                                                <h4 class="font-semibold text-gray-900 mb-3">Kontak</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">No HP</label>
                                                        <p class="text-gray-900">{{ $data->no_hp }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Email</label>
                                                        <p class="text-gray-900">{{ $data->email ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Pendidikan -->
                                            <div>
                                                <h4 class="font-semibold text-gray-900 mb-3">Pendidikan</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Nama Sekolah</label>
                                                        <p class="text-gray-900">{{ $data->nama_sekolah ?? '-' }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Tahun Lulusan</label>
                                                        <p class="text-gray-900">{{ $data->lulusan_tahun }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Program Studi -->
                                            <div>
                                                <h4 class="font-semibold text-gray-900 mb-3">Program Studi yang Dipilih</h4>
                                                <div class="grid grid-cols-2 gap-4">
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Program Studi</label>
                                                        <p class="text-gray-900 font-medium">{{ $data->programStudi->nama_program_studi ?? '-' }}</p>
                                                    </div>
                                                    <div>
                                                        <label class="text-sm font-medium text-gray-500">Fakultas</label>
                                                        <p class="text-gray-900">{{ $data->programStudi->fakultas->nama_fakultas ?? '-' }}</p>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Form Update Status -->
                                            <div class="pt-4 border-t">
                                                <h4 class="font-semibold text-gray-900 mb-3">Update Status Pendaftaran</h4>
                                                <form action="{{ route('pendaftaran.updateStatus', $data->id) }}" method="POST">
                                                    @csrf
                                                    @method('PATCH')
                                                    <div class="flex items-center gap-3">
                                                        <select name="status" required
                                                            class="flex-1 border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                                            <option value="pending" {{ $data->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="diterima" {{ $data->status === 'diterima' ? 'selected' : '' }}>Diterima</option>
                                                            <option value="ditolak" {{ $data->status === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                                        </select>
                                                        <button type="submit" 
                                                            class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors">
                                                            Update Status
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>

                                        <div class="p-4 border-t flex justify-end">
                                            <button type="button" 
                                                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300"
                                                data-modal-hide="showModal{{ $data->id }}">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Delete -->
                            <div id="deleteModal{{ $data->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto">
                                <div class="fixed inset-0 bg-black bg-opacity-60"></div>
                                <div class="flex items-center justify-center min-h-screen p-4">
                                    <div class="relative bg-white rounded-lg shadow-xl w-full max-w-sm md:max-w-md mx-auto">
                                        <div class="flex justify-between items-center p-4 border-b">
                                            <h3 class="text-lg font-semibold text-gray-900">
                                                <i class="fi fi-rs-trash text-sm mr-2"></i>Hapus Pendaftar
                                            </h3>
                                            <button type="button" class="text-gray-400 hover:text-gray-500"
                                                data-modal-hide="deleteModal{{ $data->id }}">
                                                <i class="fi fi-rs-cross-small text-xl"></i>
                                            </button>
                                        </div>

                                        <form action="{{ route('pendaftaran.destroy', $data->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <div class="p-4">
                                                <p class="text-center text-gray-900">
                                                    Apakah anda yakin ingin menghapus pendaftar
                                                    <strong>"{{ $data->nama_lengkap }}"</strong>?
                                                </p>
                                            </div>

                                            <div class="p-4 border-t flex justify-end space-x-3">
                                                <x-btn-secondary type="button" data-modal-hide="deleteModal{{ $data->id }}">
                                                    Batal
                                                </x-btn-secondary>
                                                <x-btn-danger type="submit">Hapus</x-btn-danger>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="8" class="p-4 text-center text-gray-500">Data calon mahasiswa tidak ditemukan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="p-4 border-t border-gray-200">
            {{ $calonMahasiswas->links() }}
        </div>
    </div>

    @push('js')
        @if (session('add'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    const addModal = document.getElementById('addModal');
                    if (addModal) {
                        addModal.classList.remove('hidden');
                    }
                });
            </script>
        @endif
    @endpush
</x-app-layout>
