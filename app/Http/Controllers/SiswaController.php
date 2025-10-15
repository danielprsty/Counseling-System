<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
   public function index()
    {
        return view('pages.siswa.index');
    }

    // Endpoint untuk DataTable AJAX
    public function getData()
    {
        $siswas = DB::select("SELECT * FROM data_siswa");

        // Ubah hasil query (array) menjadi format JSON yang DataTables pahami
        return response()->json([
            'data' => $siswas
        ]);
    }

    public function create()
    {
        return view('pages.siswa.create')->with('title', 'Tambah Siswa');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|unique:users,nis',
            'nama' => 'required',
            'password' => 'required|min:5',
        ]);

        User::create([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'password' => Hash::make($request->password),
            'role' => 'siswa',
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $siswa = User::findOrFail($id);
        return view('pages.siswa.edit', compact('siswa'))->with('title', 'Edit Siswa');
    }

    public function update(Request $request, $id)
    {
        $siswa = User::findOrFail($id);

        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:users,nis,' . $id,
        ]);

        $siswa->update([
            'nis' => $request->nis,
            'nama' => $request->nama,
            'password' => $request->password ? Hash::make($request->password) : $siswa->password,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
