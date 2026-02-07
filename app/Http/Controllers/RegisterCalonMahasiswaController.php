<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class RegisterCalonMahasiswaController extends Controller
{
    public function create()
    {
        $programStudis = ProgramStudi::with('fakultas')->get();
        return view('auth.register-mahasiswa', compact('programStudis'));
    }

    public function store(Request $request)
    {
        try {
            $validateData = $request->validate([
                'nik' => 'required|string|size:16|unique:calon_mahasiswas,nik',
                'nama_lengkap' => 'required|string|max:100',
                'alamat' => 'required|string',
                'jenis_kelamin' => 'required|in:L,P',
                'agama' => 'required|string|max:20',
                'tempat_lahir' => 'required|string|max:50',
                'tanggal_lahir' => 'required|date|before:today',
                'no_hp' => 'required|string|max:15',
                'lulusan_tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
                'email' => 'nullable|email|max:100|unique:calon_mahasiswas,email',
                'nama_sekolah' => 'nullable|string|max:100',
                'program_studi_id' => 'required|exists:program_studis,id',
            ], [
                'nik.required' => 'NIK tidak boleh kosong',
                'nik.size' => 'NIK harus 16 digit',
                'nik.unique' => 'NIK sudah terdaftar',
                'nama_lengkap.required' => 'Nama lengkap tidak boleh kosong',
                'alamat.required' => 'Alamat tidak boleh kosong',
                'jenis_kelamin.required' => 'Jenis kelamin harus dipilih',
                'agama.required' => 'Agama tidak boleh kosong',
                'tempat_lahir.required' => 'Tempat lahir tidak boleh kosong',
                'tanggal_lahir.required' => 'Tanggal lahir tidak boleh kosong',
                'tanggal_lahir.date' => 'Format tanggal lahir tidak valid',
                'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini',
                'no_hp.required' => 'No HP tidak boleh kosong',
                'lulusan_tahun.required' => 'Tahun lulusan tidak boleh kosong',
                'lulusan_tahun.integer' => 'Tahun lulusan harus berupa angka',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'program_studi_id.required' => 'Program studi harus dipilih',
                'program_studi_id.exists' => 'Program studi tidak valid',
            ]);

            // Generate kode pendaftaran
            $validateData['kode_pendaftaran'] = 'PMB' . date('Y') . str_pad(CalonMahasiswa::count() + 1, 4, '0', STR_PAD_LEFT);

            $calonMahasiswa = CalonMahasiswa::create($validateData);

            return redirect()->route('register.mahasiswa.success', $calonMahasiswa->id)
                ->with('success', 'Pendaftaran berhasil! Kode pendaftaran Anda: ' . $validateData['kode_pendaftaran']);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput();
        } catch (\Throwable $th) {
            Log::error('Error saat pendaftaran: ' . $th->getMessage());
            return back()->with('error', 'Gagal melakukan pendaftaran: ' . $th->getMessage())->withInput();
        }
    }

    public function success($id)
    {
        $calonMahasiswa = CalonMahasiswa::with('programStudi.fakultas')->findOrFail($id);
        return view('auth.register-success', compact('calonMahasiswa'));
    }
}
