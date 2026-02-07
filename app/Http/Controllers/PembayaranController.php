<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\CalonMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $calonMahasiswa = CalonMahasiswa::where('user_id', Auth::id())
            ->with('programStudi.fakultas', 'pembayaran')
            ->first();

        if (!$calonMahasiswa) {
            return redirect()->route('dashboard')->with('error', 'Data pendaftaran tidak ditemukan.');
        }

        if ($calonMahasiswa->status !== 'diterima') {
            return redirect()->route('dashboard')->with('error', 'Anda belum diterima. Pembayaran hanya tersedia untuk mahasiswa yang diterima.');
        }

        $pembayaran = $calonMahasiswa->pembayaran;
        $jumlahPembayaran = $calonMahasiswa->programStudi->biaya_pendaftaran;

        return view('pembayaran.index', compact('calonMahasiswa', 'pembayaran', 'jumlahPembayaran'));
    }

    public function store(Request $request)
    {
        try {
            $calonMahasiswa = CalonMahasiswa::where('user_id', Auth::id())->first();

            if (!$calonMahasiswa || $calonMahasiswa->status !== 'diterima') {
                return back()->with('error', 'Anda tidak memiliki akses untuk melakukan pembayaran.');
            }

            // Cek apakah sudah ada pembayaran pending atau lunas
            $existingPembayaran = Pembayaran::where('calon_mahasiswa_id', $calonMahasiswa->id)
                ->whereIn('status_pembayaran', ['pending', 'lunas'])
                ->first();

            if ($existingPembayaran) {
                return back()->with('error', 'Anda sudah memiliki pembayaran yang sedang diproses atau sudah lunas.');
            }

            $validateData = $request->validate([
                'metode_pembayaran' => 'required|string|max:50',
                'bukti_pembayaran' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            ], [
                'metode_pembayaran.required' => 'Metode pembayaran harus dipilih',
                'bukti_pembayaran.required' => 'Bukti pembayaran harus diupload',
                'bukti_pembayaran.mimes' => 'Bukti pembayaran harus berformat PDF, JPG, JPEG, atau PNG',
                'bukti_pembayaran.max' => 'Ukuran file maksimal 2MB',
            ]);

            // Generate kode pembayaran
            $kodePembayaran = Pembayaran::generateKodePembayaran();

            // Get biaya pendaftaran from program studi
            $calonMahasiswa->load('programStudi');
            $jumlahPembayaran = $calonMahasiswa->programStudi->biaya_pendaftaran;

            // Upload file
            $file = $request->file('bukti_pembayaran');
            $filename = $kodePembayaran . '_' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/bukti_pembayaran', $filename);

            // Create pembayaran
            Pembayaran::create([
                'kode_pembayaran' => $kodePembayaran,
                'calon_mahasiswa_id' => $calonMahasiswa->id,
                'program_studi_id' => $calonMahasiswa->program_studi_id,
                'jumlah_pembayaran' => $jumlahPembayaran,
                'status_pembayaran' => 'pending',
                'metode_pembayaran' => $validateData['metode_pembayaran'],
                'tanggal_pembayaran' => now(),
                'bukti_pembayaran' => 'bukti_pembayaran/' . $filename,
            ]);

            return back()->with('success', 'Bukti pembayaran berhasil diupload. Menunggu verifikasi admin.');
        } catch (\Throwable $th) {
            Log::error('Error saat upload pembayaran: ' . $th->getMessage());
            return back()->with('error', 'Gagal upload pembayaran: ' . $th->getMessage())->withInput();
        }
    }
}
