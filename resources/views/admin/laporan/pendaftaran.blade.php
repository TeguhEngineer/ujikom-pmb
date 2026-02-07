<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-users text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Laporan Pendaftaran</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Laporan Pendaftaran</span>
        </div>
    </x-slot>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 my-4">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Pendaftar</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fi fi-rs-users text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Pending</p>
                    <p class="text-2xl font-bold text-yellow-600">{{ $stats['pending'] }}</p>
                </div>
                <div class="p-3 bg-yellow-100 rounded-lg">
                    <i class="fi fi-rs-hourglass text-xl text-yellow-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Diterima</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['diterima'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fi fi-rs-check-circle text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Ditolak</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['ditolak'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fi fi-rs-octagon-xmark text-xl text-red-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="my-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <!-- Filter -->
        <div class="p-4 border-b border-gray-200">
            <form action="{{ route('laporan.pendaftaran') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <x-label for="status">Status</x-label>
                        <x-select-input name="status" id="status" class="w-full">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="diterima" {{ request('status') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                            <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        </x-select-input>
                    </div>

                    <div>
                        <x-label for="fakultas_id">Fakultas</x-label>
                        <x-select-input name="fakultas_id" id="fakultas_id" class="w-full">
                            <option value="">Semua Fakultas</option>
                            @foreach($fakultas as $f)
                                <option value="{{ $f->id }}" {{ request('fakultas_id') == $f->id ? 'selected' : '' }}>
                                    {{ $f->nama_fakultas }}
                                </option>
                            @endforeach
                        </x-select-input>
                    </div>

                    <div>
                        <x-label for="program_studi_id">Program Studi</x-label>
                        <x-select-input name="program_studi_id" id="program_studi_id" class="w-full">
                            <option value="">Semua Prodi</option>
                            @foreach($programStudis as $prodi)
                                <option value="{{ $prodi->id }}" {{ request('program_studi_id') == $prodi->id ? 'selected' : '' }}>
                                    {{ $prodi->nama_program_studi }}
                                </option>
                            @endforeach
                        </x-select-input>
                    </div>

                    <div>
                        <x-label for="tanggal_dari">Tanggal Dari</x-label>
                        <x-text-input type="date" name="tanggal_dari" id="tanggal_dari" value="{{ request('tanggal_dari') }}" class="w-full" />
                    </div>

                    <div>
                        <x-label for="tanggal_sampai">Tanggal Sampai</x-label>
                        <x-text-input type="date" name="tanggal_sampai" id="tanggal_sampai" value="{{ request('tanggal_sampai') }}" class="w-full" />
                    </div>
                </div>

                <div class="flex gap-2">
                    <x-btn-primary type="submit">
                        <i class="fi fi-rs-search mr-2"></i>
                        Filter
                    </x-btn-primary>
                    <a href="{{ route('laporan.pendaftaran') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Reset
                    </a>
                    <a href="{{ route('laporan.pendaftaran.print', request()->all()) }}" target="_blank" class="ml-auto px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
                        <i class="fi fi-rs-print mr-2"></i>
                        Cetak Laporan
                    </a>
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="p-4">
            <div class="overflow-x-auto rounded-md">
                <table class="min-w-full text-left text-gray-500">
                    <thead class="bg-gray-100 text-sm text-gray-700 uppercase">
                        <tr>
                            <th scope="col" class="px-2 py-3 w-12 text-center">No.</th>
                            <th scope="col" class="p-3">Kode Pendaftaran</th>
                            <th scope="col" class="p-3">Nama Lengkap</th>
                            <th scope="col" class="p-3">Program Studi</th>
                            <th scope="col" class="p-3">Fakultas</th>
                            <th scope="col" class="p-3">Tanggal Daftar</th>
                            <th scope="col" class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr class="bg-white text-gray-900 border-b hover:bg-gray-100">
                                <td class="px-2 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    <span class="font-medium">{{ $item->kode_pendaftaran }}</span>
                                </td>
                                <td class="p-3">{{ $item->nama_lengkap }}</td>
                                <td class="p-3">{{ $item->programStudi->nama_program_studi }}</td>
                                <td class="p-3">{{ $item->programStudi->fakultas->nama_fakultas }}</td>
                                <td class="p-3">{{ $item->created_at->format('d/m/Y') }}</td>
                                <td class="p-3">
                                    @if($item->status === 'pending')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($item->status === 'diterima')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-green-100 text-green-800">Diterima</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-red-100 text-red-800">Ditolak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-8 text-center text-gray-500">
                                    <i class="fi fi-rs-inbox text-4xl mb-2"></i>
                                    <p>Tidak ada data</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <style>
        @media print {
            .no-print { display: none !important; }
            body { print-color-adjust: exact; -webkit-print-color-adjust: exact; }
        }
    </style>
</x-app-layout>
