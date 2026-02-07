<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Pendaftaran Mahasiswa Baru</title>
    <style>
        @page {
            size: A4;
            margin: 15mm;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 11pt;
            line-height: 1.4;
            color: #000;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid #000;
        }

        .header h1 {
            font-size: 18pt;
            font-weight: bold;
            margin-bottom: 5px;
            text-transform: uppercase;
        }

        .header h2 {
            font-size: 14pt;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 10pt;
            margin: 2px 0;
        }

        .info-section {
            margin: 15px 0;
        }

        .info-section table {
            width: 100%;
            margin-bottom: 10px;
        }

        .info-section td {
            padding: 3px 0;
            font-size: 10pt;
        }

        .info-section td:first-child {
            width: 150px;
            font-weight: bold;
        }

        .statistics {
            margin: 15px 0;
            padding: 10px;
            background-color: #f5f5f5;
            border: 1px solid #ddd;
        }

        .statistics table {
            width: 100%;
        }

        .statistics td {
            padding: 5px;
            font-size: 10pt;
        }

        .statistics td:first-child {
            font-weight: bold;
            width: 200px;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            font-size: 9pt;
        }

        .data-table th {
            background-color: #333;
            color: white;
            padding: 8px 5px;
            text-align: left;
            font-weight: bold;
            border: 1px solid #000;
        }

        .data-table td {
            padding: 6px 5px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        .data-table tbody tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .status-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 3px;
            font-size: 8pt;
            font-weight: bold;
        }

        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }

        .status-diterima {
            background-color: #d4edda;
            color: #155724;
        }

        .status-ditolak {
            background-color: #f8d7da;
            color: #721c24;
        }

        .footer {
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature-section {
            margin-top: 40px;
            text-align: right;
        }

        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }

        @media print {
            body {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .no-print {
                display: none;
            }

            .page-break {
                page-break-after: always;
            }
        }

        .print-button {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.2);
        }

        .print-button:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <button onclick="window.print()" class="print-button no-print">🖨️ Cetak Laporan</button>

    <!-- Header -->
    <div class="header">
        <h1>Universitas XYZ</h1>
        <h2>Laporan Pendaftaran Mahasiswa Baru</h2>
        <p>Jl. Pendidikan No. 123, Jakarta | Telp: (021) 1234-5678 | Email: pmb@university.ac.id</p>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d F Y, H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Dicetak Oleh</td>
                <td>: {{ Auth::user()->name }}</td>
            </tr>
            @if($filters['tanggal_dari'] || $filters['tanggal_sampai'])
            <tr>
                <td>Periode</td>
                <td>: 
                    @if($filters['tanggal_dari'] && $filters['tanggal_sampai'])
                        {{ \Carbon\Carbon::parse($filters['tanggal_dari'])->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($filters['tanggal_sampai'])->format('d/m/Y') }}
                    @elseif($filters['tanggal_dari'])
                        Dari {{ \Carbon\Carbon::parse($filters['tanggal_dari'])->format('d/m/Y') }}
                    @else
                        Sampai {{ \Carbon\Carbon::parse($filters['tanggal_sampai'])->format('d/m/Y') }}
                    @endif
                </td>
            </tr>
            @endif
            @if($filters['status'])
            <tr>
                <td>Status</td>
                <td>: {{ ucfirst($filters['status']) }}</td>
            </tr>
            @endif
        </table>
    </div>

    <!-- Statistics -->
    <div class="statistics">
        <table>
            <tr>
                <td>Total Pendaftar</td>
                <td>: <strong>{{ $stats['total'] }}</strong> orang</td>
                <td>Menunggu Verifikasi</td>
                <td>: <strong>{{ $stats['pending'] }}</strong> orang</td>
            </tr>
            <tr>
                <td>Diterima</td>
                <td>: <strong>{{ $stats['diterima'] }}</strong> orang</td>
                <td>Ditolak</td>
                <td>: <strong>{{ $stats['ditolak'] }}</strong> orang</td>
            </tr>
        </table>
    </div>

    <!-- Data Table -->
    <table class="data-table">
        <thead>
            <tr>
                <th style="width: 30px;">No</th>
                <th style="width: 100px;">Kode</th>
                <th>Nama Lengkap</th>
                <th>Program Studi</th>
                <th style="width: 100px;">Tanggal Daftar</th>
                <th style="width: 80px;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $index => $item)
            <tr>
                <td style="text-align: center;">{{ $index + 1 }}</td>
                <td>{{ $item->kode_pendaftaran }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->nama_program_studi }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tanggal_daftar)->format('d/m/Y') }}</td>
                <td>
                    @if($item->status === 'pending')
                        <span class="status-badge status-pending">Pending</span>
                    @elseif($item->status === 'diterima')
                        <span class="status-badge status-diterima">Diterima</span>
                    @else
                        <span class="status-badge status-ditolak">Ditolak</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center; padding: 20px;">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Footer -->
    <div class="footer">
        <div class="signature-section">
            <div class="signature-box">
                <p>Jakarta, {{ date('d F Y') }}</p>
                <p style="font-weight: bold;">Kepala Bagian PMB</p>
                <div class="signature-line">
                    <p style="font-weight: bold;">(__________________)</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
