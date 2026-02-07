<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <i class="fi fi-rs-money text-2xl leading-none relative"></i>
            <h2 class="text-2xl font-semibold text-gray-800">Laporan Pembayaran</h2>
        </div>

        <div class="flex gap-2 items-center">
            <i class="fi fi-rs-home text-sm"></i>
            <a href="{{ route('dashboard') }}" class="text-gray-800 text-sm gap-2">Dashboard</a>
            <span class="text-gray-400">/</span>
            <span class="text-gray-600 text-sm">Laporan Pembayaran</span>
        </div>
    </x-slot>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 my-4">
        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Pembayaran</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total'] }}</p>
                </div>
                <div class="p-3 bg-blue-100 rounded-lg">
                    <i class="fi fi-rs-file-invoice-dollar text-xl text-blue-600"></i>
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
                    <p class="text-sm text-gray-600">Lunas</p>
                    <p class="text-2xl font-bold text-green-600">{{ $stats['lunas'] }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fi fi-rs-check-circle text-xl text-green-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Gagal</p>
                    <p class="text-2xl font-bold text-red-600">{{ $stats['gagal'] }}</p>
                </div>
                <div class="p-3 bg-red-100 rounded-lg">
                    <i class="fi fi-rs-octagon-xmark text-xl text-red-600"></i>
                </div>
            </div>
        </div>

        <div class="bg-white border border-gray-200 rounded-lg shadow-sm p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-600">Total Nominal</p>
                    <p class="text-lg font-bold text-green-600">Rp {{ number_format($stats['total_nominal'], 0, ',', '.') }}</p>
                </div>
                <div class="p-3 bg-green-100 rounded-lg">
                    <i class="fi fi-rs-sack-dollar text-xl text-green-600"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="my-4 bg-white border border-gray-200 rounded-lg shadow-sm">
        <!-- Filter -->
        <div class="p-4 border-b border-gray-200">
            <form action="{{ route('laporan.pembayaran') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <x-label for="status_pembayaran">Status</x-label>
                        <x-select-input name="status_pembayaran" id="status_pembayaran" class="w-full">
                            <option value="">Semua Status</option>
                            <option value="pending" {{ request('status_pembayaran') == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="lunas" {{ request('status_pembayaran') == 'lunas' ? 'selected' : '' }}>Lunas</option>
                            <option value="gagal" {{ request('status_pembayaran') == 'gagal' ? 'selected' : '' }}>Gagal</option>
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
                    <a href="{{ route('laporan.pembayaran') }}" class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                        Reset
                    </a>
                    <a href="{{ route('laporan.pembayaran.print', request()->all()) }}" target="_blank" class="ml-auto px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 flex items-center">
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
                            <th scope="col" class="p-3">Kode Pembayaran</th>
                            <th scope="col" class="p-3">Mahasiswa</th>
                            <th scope="col" class="p-3">Program Studi</th>
                            <th scope="col" class="p-3">Jumlah</th>
                            <th scope="col" class="p-3">Tanggal</th>
                            <th scope="col" class="p-3">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $index => $item)
                            <tr class="bg-white text-gray-900 border-b hover:bg-gray-100">
                                <td class="px-2 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="p-3">
                                    <span class="font-medium">{{ $item->kode_pembayaran }}</span>
                                </td>
                                <td class="p-3">
                                    <div>
                                        <div class="font-medium">{{ $item->calonMahasiswa->nama_lengkap }}</div>
                                        <div class="text-sm text-gray-500">{{ $item->calonMahasiswa->kode_pendaftaran }}</div>
                                    </div>
                                </td>
                                <td class="p-3">{{ $item->programStudi->nama_program_studi }}</td>
                                <td class="p-3">
                                    <span class="font-medium text-green-600">Rp {{ number_format($item->jumlah_pembayaran, 0, ',', '.') }}</span>
                                </td>
                                <td class="p-3">{{ $item->tanggal_pembayaran->format('d/m/Y') }}</td>
                                <td class="p-3">
                                    @if($item->status_pembayaran === 'pending')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-yellow-100 text-yellow-800">Pending</span>
                                    @elseif($item->status_pembayaran === 'lunas')
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-green-100 text-green-800">Lunas</span>
                                    @else
                                        <span class="px-2.5 py-0.5 text-xs rounded-full bg-red-100 text-red-800">Gagal</span>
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
