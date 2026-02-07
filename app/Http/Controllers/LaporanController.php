<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\Pembayaran;
use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function pendaftaran(Request $request)
    {
        $programStudis = ProgramStudi::all();
        $fakultas = Fakultas::all();

        // Gunakan Stored Procedure untuk mengambil data
        $data = DB::select('CALL sp_laporan_pendaftaran(?, ?, ?, ?, ?)', [
            $request->status,
            $request->fakultas_id,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        // Gunakan Stored Procedure untuk statistik
        $statsResult = DB::select('CALL sp_statistik_pendaftaran(?, ?, ?, ?, ?)', [
            $request->status,
            $request->fakultas_id,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        $stats = [
            'total' => $statsResult[0]->total ?? 0,
            'pending' => $statsResult[0]->pending ?? 0,
            'diterima' => $statsResult[0]->diterima ?? 0,
            'ditolak' => $statsResult[0]->ditolak ?? 0,
        ];

        return view('admin.laporan.pendaftaran', compact('data', 'stats', 'programStudis', 'fakultas'));
    }

    public function pembayaran(Request $request)
    {
        $programStudis = ProgramStudi::all();

        // Gunakan Stored Procedure untuk mengambil data
        $data = DB::select('CALL sp_laporan_pembayaran(?, ?, ?, ?)', [
            $request->status_pembayaran,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        // Gunakan Stored Procedure untuk statistik
        $statsResult = DB::select('CALL sp_statistik_pembayaran(?, ?, ?, ?)', [
            $request->status_pembayaran,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        $stats = [
            'total' => $statsResult[0]->total ?? 0,
            'pending' => $statsResult[0]->pending ?? 0,
            'lunas' => $statsResult[0]->lunas ?? 0,
            'gagal' => $statsResult[0]->gagal ?? 0,
            'total_nominal' => $statsResult[0]->total_lunas ?? 0,
        ];

        return view('admin.laporan.pembayaran', compact('data', 'stats', 'programStudis'));
    }

    public function printPendaftaran(Request $request)
    {
        // Gunakan Stored Procedure untuk mengambil data
        $data = DB::select('CALL sp_laporan_pendaftaran(?, ?, ?, ?, ?)', [
            $request->status,
            $request->fakultas_id,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        // Gunakan Stored Procedure untuk statistik
        $statsResult = DB::select('CALL sp_statistik_pendaftaran(?, ?, ?, ?, ?)', [
            $request->status,
            $request->fakultas_id,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        $stats = [
            'total' => $statsResult[0]->total ?? 0,
            'pending' => $statsResult[0]->pending ?? 0,
            'diterima' => $statsResult[0]->diterima ?? 0,
            'ditolak' => $statsResult[0]->ditolak ?? 0,
        ];

        $filters = [
            'status' => $request->status,
            'program_studi_id' => $request->program_studi_id,
            'fakultas_id' => $request->fakultas_id,
            'tanggal_dari' => $request->tanggal_dari,
            'tanggal_sampai' => $request->tanggal_sampai,
        ];

        return view('admin.laporan.print-pendaftaran', compact('data', 'stats', 'filters'));
    }

    public function printPembayaran(Request $request)
    {
        // Gunakan Stored Procedure untuk mengambil data
        $data = DB::select('CALL sp_laporan_pembayaran(?, ?, ?, ?)', [
            $request->status_pembayaran,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        // Gunakan Stored Procedure untuk statistik
        $statsResult = DB::select('CALL sp_statistik_pembayaran(?, ?, ?, ?)', [
            $request->status_pembayaran,
            $request->program_studi_id,
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);

        $stats = [
            'total' => $statsResult[0]->total ?? 0,
            'pending' => $statsResult[0]->pending ?? 0,
            'lunas' => $statsResult[0]->lunas ?? 0,
            'gagal' => $statsResult[0]->gagal ?? 0,
            'total_nominal' => $statsResult[0]->total_lunas ?? 0,
        ];

        $filters = [
            'status_pembayaran' => $request->status_pembayaran,
            'program_studi_id' => $request->program_studi_id,
            'tanggal_dari' => $request->tanggal_dari,
            'tanggal_sampai' => $request->tanggal_sampai,
        ];

        return view('admin.laporan.print-pembayaran', compact('data', 'stats', 'filters'));
    }
}
