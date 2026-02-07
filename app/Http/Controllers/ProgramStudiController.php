<?php

namespace App\Http\Controllers;

use App\Models\ProgramStudi;
use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ProgramStudiController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $search = $request->query('search');

        $programStudis = ProgramStudi::with('fakultas')
            ->when($search, function ($query) use ($search) {
                return $query->where('nama_program_studi', 'like', '%' . $search . '%')
                            ->orWhere('kode_program_studi', 'like', '%' . $search . '%');
            })
            ->paginate($perPage)
            ->appends(request()->query());

        $fakultas = Fakultas::all();

        return view('program_studi.index', compact('programStudis', 'fakultas'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function store(Request $request)
    {
        try {
            $validateData = $request->validate([
                'kode_program_studi' => 'required|string|max:10|unique:program_studis,kode_program_studi',
                'nama_program_studi' => 'required|string|max:100',
                'fakultas_id' => 'required|exists:fakultas,id',
                'biaya_pendaftaran' => 'required|numeric|min:0',
                'kuota_mahasiswa' => 'required|integer|min:0',
            ], [
                'kode_program_studi.required' => 'Kode program studi tidak boleh kosong',
                'kode_program_studi.unique' => 'Kode program studi sudah terdaftar',
                'nama_program_studi.required' => 'Nama program studi tidak boleh kosong',
                'fakultas_id.required' => 'Fakultas harus dipilih',
                'fakultas_id.exists' => 'Fakultas tidak valid',
                'biaya_pendaftaran.required' => 'Biaya pendaftaran tidak boleh kosong',
                'biaya_pendaftaran.numeric' => 'Biaya pendaftaran harus berupa angka',
                'biaya_pendaftaran.min' => 'Biaya pendaftaran minimal 0',
                'kuota_mahasiswa.required' => 'Kuota mahasiswa tidak boleh kosong',
                'kuota_mahasiswa.integer' => 'Kuota mahasiswa harus berupa angka',
                'kuota_mahasiswa.min' => 'Kuota mahasiswa minimal 0',
            ]);

            ProgramStudi::create($validateData);
            return back()->with('success', 'Data program studi "' . $validateData['nama_program_studi'] . '" berhasil ditambahkan.');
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

    public function update(Request $request, $id)
    {
        try {
            $validateData = $request->validate([
                'kode_program_studi' => 'required|string|max:10|unique:program_studis,kode_program_studi,' . $id,
                'nama_program_studi' => 'required|string|max:100',
                'fakultas_id' => 'required|exists:fakultas,id',
                'biaya_pendaftaran' => 'required|numeric|min:0',
                'kuota_mahasiswa' => 'required|integer|min:0',
            ], [
                'kode_program_studi.required' => 'Kode program studi tidak boleh kosong',
                'kode_program_studi.unique' => 'Kode program studi sudah terdaftar',
                'nama_program_studi.required' => 'Nama program studi tidak boleh kosong',
                'fakultas_id.required' => 'Fakultas harus dipilih',
                'fakultas_id.exists' => 'Fakultas tidak valid',
                'biaya_pendaftaran.required' => 'Biaya pendaftaran tidak boleh kosong',
                'biaya_pendaftaran.numeric' => 'Biaya pendaftaran harus berupa angka',
                'biaya_pendaftaran.min' => 'Biaya pendaftaran minimal 0',
                'kuota_mahasiswa.required' => 'Kuota mahasiswa tidak boleh kosong',
                'kuota_mahasiswa.integer' => 'Kuota mahasiswa harus berupa angka',
                'kuota_mahasiswa.min' => 'Kuota mahasiswa minimal 0',
            ]);

            ProgramStudi::findOrFail($id)->update($validateData);
            return back()->with('success', 'Data program studi "' . $validateData['nama_program_studi'] . '" berhasil diubah.');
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
        $programStudi = ProgramStudi::findOrFail($id);
        $nama = $programStudi->nama_program_studi;
        $programStudi->delete();

        return back()->with('success', 'Data program studi "' . $nama . '" berhasil dihapus.');
    }
}
