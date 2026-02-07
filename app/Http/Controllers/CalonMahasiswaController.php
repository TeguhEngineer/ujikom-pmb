<?php

namespace App\Http\Controllers;

use App\Models\CalonMahasiswa;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CalonMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $search = $request->query('search');

        $calonMahasiswas = CalonMahasiswa::with('programStudi.fakultas')
            ->when($search, function ($query) use ($search) {
                return $query->where('nama_lengkap', 'like', '%' . $search . '%')
                            ->orWhere('kode_pendaftaran', 'like', '%' . $search . '%')
                            ->orWhere('nik', 'like', '%' . $search . '%');
            })
            ->paginate($perPage)
            ->appends(request()->query());

        $programStudis = ProgramStudi::with('fakultas')->get();

        return view('pendaftaran.index', compact('calonMahasiswas', 'programStudis'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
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
                'tanggal_lahir' => 'required|date',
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

            CalonMahasiswa::create($validateData);
            return back()->with('success', 'Data calon mahasiswa "' . $validateData['nama_lengkap'] . '" berhasil ditambahkan dengan kode: ' . $validateData['kode_pendaftaran']);
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('add');
        } catch (\Throwable $th) {
            Log::error('Error saat menyimpan data: ' . $th->getMessage());
            return back()->with('error', 'Gagal menyimpan data: ' . $th->getMessage());
        }
    }

    public function show($id)
    {
        $calonMahasiswa = CalonMahasiswa::with('programStudi.fakultas')->findOrFail($id);
        return view('pendaftaran.show', compact('calonMahasiswa'));
    }

    public function update(Request $request, $id)
    {
        try {
            $validateData = $request->validate([
                'nik' => 'required|string|size:16|unique:calon_mahasiswas,nik,' . $id,
                'nama_lengkap' => 'required|string|max:100',
                'alamat' => 'required|string',
                'jenis_kelamin' => 'required|in:L,P',
                'agama' => 'required|string|max:20',
                'tempat_lahir' => 'required|string|max:50',
                'tanggal_lahir' => 'required|date',
                'no_hp' => 'required|string|max:15',
                'lulusan_tahun' => 'required|integer|min:1900|max:' . (date('Y') + 1),
                'email' => 'nullable|email|max:100|unique:calon_mahasiswas,email,' . $id,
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
                'no_hp.required' => 'No HP tidak boleh kosong',
                'lulusan_tahun.required' => 'Tahun lulusan tidak boleh kosong',
                'lulusan_tahun.integer' => 'Tahun lulusan harus berupa angka',
                'email.email' => 'Format email tidak valid',
                'email.unique' => 'Email sudah terdaftar',
                'program_studi_id.required' => 'Program studi harus dipilih',
                'program_studi_id.exists' => 'Program studi tidak valid',
            ]);

            CalonMahasiswa::findOrFail($id)->update($validateData);
            return back()->with('success', 'Data calon mahasiswa "' . $validateData['nama_lengkap'] . '" berhasil diubah.');
        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->validator)
                ->withInput()
                ->with('edit_id', $id);
        } catch (\Throwable $th) {
            Log::error('Error saat menyimpan data: ' . $th->getMessage());
            return back()->with('error', 'Gagal menyimpan data: ' . $th->getMessage());
        }
    }

    public function destroy($id)
    {
        $calonMahasiswa = CalonMahasiswa::findOrFail($id);
        $nama = $calonMahasiswa->nama_lengkap;
        $calonMahasiswa->delete();

        return back()->with('success', 'Data calon mahasiswa "' . $nama . '" berhasil dihapus.');
    }

    public function updateStatus(Request $request, $id)
    {
        try {
            $validateData = $request->validate([
                'status' => 'required|in:pending,diterima,ditolak',
            ], [
                'status.required' => 'Status harus dipilih',
                'status.in' => 'Status tidak valid',
            ]);

            $calonMahasiswa = CalonMahasiswa::findOrFail($id);
            $calonMahasiswa->update($validateData);

            return back()->with('success', 'Status pendaftar "' . $calonMahasiswa->nama_lengkap . '" berhasil diubah menjadi ' . $validateData['status'] . '.');
        } catch (\Throwable $th) {
            Log::error('Error saat update status: ' . $th->getMessage());
            return back()->with('error', 'Gagal update status: ' . $th->getMessage());
        }
    }
}
