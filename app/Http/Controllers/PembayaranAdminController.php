<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PembayaranAdminController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $search = $request->query('search');
        $status = $request->query('status');

        $pembayarans = Pembayaran::with('calonMahasiswa', 'programStudi')
            ->when($search, function ($query) use ($search) {
                return $query->where('kode_pembayaran', 'like', '%' . $search . '%')
                    ->orWhereHas('calonMahasiswa', function ($q) use ($search) {
                        $q->where('nama_lengkap', 'like', '%' . $search . '%')
                          ->orWhere('kode_pendaftaran', 'like', '%' . $search . '%');
                    });
            })
            ->when($status, function ($query) use ($status) {
                return $query->where('status_pembayaran', $status);
            })
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->appends(request()->query());

        return view('admin.pembayaran.index', compact('pembayarans'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function show($id)
    {
        $pembayaran = Pembayaran::with('calonMahasiswa', 'programStudi.fakultas')->findOrFail($id);
        
        return response()->json([
            'success' => true,
            'data' => $pembayaran
        ]);
    }

    public function update(Request $request, $id)
    {
        try {
            $validateData = $request->validate([
                'status_pembayaran' => 'required|in:lunas,gagal',
                'keterangan' => 'nullable|string|max:500',
            ], [
                'status_pembayaran.required' => 'Status pembayaran harus dipilih',
                'status_pembayaran.in' => 'Status pembayaran tidak valid',
                'keterangan.max' => 'Keterangan maksimal 500 karakter',
            ]);

            $pembayaran = Pembayaran::findOrFail($id);

            if ($pembayaran->status_pembayaran !== 'pending') {
                return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
            }

            $pembayaran->update([
                'status_pembayaran' => $validateData['status_pembayaran'],
                'keterangan' => $validateData['keterangan'],
            ]);

            $statusText = $validateData['status_pembayaran'] === 'lunas' ? 'disetujui' : 'ditolak';
            return back()->with('success', "Pembayaran {$pembayaran->kode_pembayaran} berhasil {$statusText}.");
        } catch (\Throwable $th) {
            Log::error('Error saat update status pembayaran: ' . $th->getMessage());
            return back()->with('error', 'Gagal update status pembayaran: ' . $th->getMessage());
        }
    }
}
