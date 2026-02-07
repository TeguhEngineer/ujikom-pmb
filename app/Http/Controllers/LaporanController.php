<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\Pembayaran;
use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function pendaftaran(Request $request)
    {
        $programStudis = ProgramStudi::all();
        $fakultas = Fakultas::all();

        $query = CalonMahasiswa::with('programStudi.fakultas');

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by program studi
        if ($request->program_studi_id) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        // Filter by fakultas
        if ($request->fakultas_id) {
            $query->whereHas('programStudi', function($q) use ($request) {
                $q->where('fakultas_id', $request->fakultas_id);
            });
        }

        // Filter by date range
        if ($request->tanggal_dari) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $data->count(),
            'pending' => $data->where('status', 'pending')->count(),
            'diterima' => $data->where('status', 'diterima')->count(),
            'ditolak' => $data->where('status', 'ditolak')->count(),
        ];

        return view('admin.laporan.pendaftaran', compact('data', 'stats', 'programStudis', 'fakultas'));
    }

    public function pembayaran(Request $request)
    {
        $programStudis = ProgramStudi::all();

        $query = Pembayaran::with('calonMahasiswa', 'programStudi');

        // Filter by status
        if ($request->status_pembayaran) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        // Filter by program studi
        if ($request->program_studi_id) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        // Filter by date range
        if ($request->tanggal_dari) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderBy('tanggal_pembayaran', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $data->count(),
            'pending' => $data->where('status_pembayaran', 'pending')->count(),
            'lunas' => $data->where('status_pembayaran', 'lunas')->count(),
            'gagal' => $data->where('status_pembayaran', 'gagal')->count(),
            'total_nominal' => $data->where('status_pembayaran', 'lunas')->sum('jumlah_pembayaran'),
        ];

        return view('admin.laporan.pembayaran', compact('data', 'stats', 'programStudis'));
    }

    public function printPendaftaran(Request $request)
    {
        $query = CalonMahasiswa::with('programStudi.fakultas');

        // Filter by status
        if ($request->status) {
            $query->where('status', $request->status);
        }

        // Filter by program studi
        if ($request->program_studi_id) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        // Filter by fakultas
        if ($request->fakultas_id) {
            $query->whereHas('programStudi', function($q) use ($request) {
                $q->where('fakultas_id', $request->fakultas_id);
            });
        }

        // Filter by date range
        if ($request->tanggal_dari) {
            $query->whereDate('created_at', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $data->count(),
            'pending' => $data->where('status', 'pending')->count(),
            'diterima' => $data->where('status', 'diterima')->count(),
            'ditolak' => $data->where('status', 'ditolak')->count(),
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
        $query = Pembayaran::with('calonMahasiswa', 'programStudi');

        // Filter by status
        if ($request->status_pembayaran) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        // Filter by program studi
        if ($request->program_studi_id) {
            $query->where('program_studi_id', $request->program_studi_id);
        }

        // Filter by date range
        if ($request->tanggal_dari) {
            $query->whereDate('tanggal_pembayaran', '>=', $request->tanggal_dari);
        }
        if ($request->tanggal_sampai) {
            $query->whereDate('tanggal_pembayaran', '<=', $request->tanggal_sampai);
        }

        $data = $query->orderBy('tanggal_pembayaran', 'desc')->get();

        // Statistics
        $stats = [
            'total' => $data->count(),
            'pending' => $data->where('status_pembayaran', 'pending')->count(),
            'lunas' => $data->where('status_pembayaran', 'lunas')->count(),
            'gagal' => $data->where('status_pembayaran', 'gagal')->count(),
            'total_nominal' => $data->where('status_pembayaran', 'lunas')->sum('jumlah_pembayaran'),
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
