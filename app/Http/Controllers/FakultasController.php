<?php

namespace App\Http\Controllers;

use App\Models\Fakultas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class FakultasController extends Controller
{
    public function index(Request $request)
    {
        $perPage = $request->query('per_page', 10);
        $search = $request->query('search');

        $fakultas = Fakultas::when($search, function ($query) use ($search) {
            return $query->where('nama_fakultas', 'like', '%' . $search . '%')
                        ->orWhere('kode_fakultas', 'like', '%' . $search . '%');
        })
            ->paginate($perPage)
            ->appends(request()->query());

        return view('fakultas.index', compact('fakultas'))
            ->with('i', (request()->input('page', 1) - 1) * $perPage);
    }

    public function store(Request $request)
    {
        try {
            $validateData = $request->validate([
                'kode_fakultas' => 'required|string|max:10|unique:fakultas,kode_fakultas',
                'nama_fakultas' => 'required|string|max:100',
            ], [
                'kode_fakultas.required' => 'Kode fakultas tidak boleh kosong',
                'kode_fakultas.unique' => 'Kode fakultas sudah terdaftar',
                'nama_fakultas.required' => 'Nama fakultas tidak boleh kosong',
            ]);

            Fakultas::create($validateData);
            return back()->with('success', 'Data fakultas "' . $validateData['nama_fakultas'] . '" berhasil ditambahkan.');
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
                'kode_fakultas' => 'required|string|max:10|unique:fakultas,kode_fakultas,' . $id,
                'nama_fakultas' => 'required|string|max:100',
            ], [
                'kode_fakultas.required' => 'Kode fakultas tidak boleh kosong',
                'kode_fakultas.unique' => 'Kode fakultas sudah terdaftar',
                'nama_fakultas.required' => 'Nama fakultas tidak boleh kosong',
            ]);

            Fakultas::findOrFail($id)->update($validateData);
            return back()->with('success', 'Data fakultas "' . $validateData['nama_fakultas'] . '" berhasil diubah.');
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
        $fakultas = Fakultas::findOrFail($id);
        $nama = $fakultas->nama_fakultas;
        $fakultas->delete();

        return back()->with('success', 'Data fakultas "' . $nama . '" berhasil dihapus.');
    }
}
