<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\JenisLayanan;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class JenisLayananController extends Controller
{
   public function index()
    {
        return view('pages.jenis-layanan.index');
    }

    // Endpoint untuk DataTable AJAX
    public function getData()
    {
        $data = DB::select("SELECT * FROM jenis_layanan WHERE flg_aktif = '1'");

        // Ubah hasil query (array) menjadi format JSON yang DataTables pahami
        return response()->json([
            'data' => $data
        ]);
    }

    public function create()
    {
        return view('pages.siswa.create')->with('title', 'Tambah Siswa');
    }

    public function store(Request $request)
    {
        // ✅ Validasi input
        $validator = Validator::make($request->all(), [
            'nama' => 'required',
        ], [
            'nama.required' => 'Nama wajib diisi.',
        ]);

        // ✅ Jika validasi gagal
          if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'errors' => $validator->errors()
            ], 422);
        }


         DB::beginTransaction();
        try {
            // === 1️⃣ Simpan Data Siswa (Tabel: data_siswa) ===
            $data = JenisLayanan::create([
                'nama' => $request->nama,
                 'flg_aktif' => '1',
            ]);

            DB::commit();

            return response()->json([
                'status' => 'success',
                'message' => 'Data jenis layanan berhasil disimpan.',
                'data' => $data
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error' => $e->getMessage()
            ], 500);
        }
    }




       public function edit($id)
    {
        try {
            // Cari data siswa berdasarkan NIS
            $data = JenisLayanan::where('id', $id)->first();
            
            if (!$data) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Jenis Layanan tidak ditemukan',
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $data,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function update(Request $request, $id)
        {
            try {
                
                $data = JenisLayanan::findOrFail($id);

                $data->nama = $request->input('nama');
                $data->save();

                return response()->json([
                    'status' => 'success',
                    'message' => 'Data berhasil diperbarui',
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'status' => 'error',
                    'message' => $e->getMessage(),
                ]);
            }
        }

          public function delete(Request $request, $id)
            {
                try {
                
                    // === 1️⃣ Update Data Siswa ===
                    $siswa = JenisLayanan::findOrFail($id);
                    $siswa->flg_aktif = '0';
                    $siswa->save();

                    return response()->json([
                        'status' => 'success',
                        'message' => 'Data Jenis Layanan Berhasil Di Hapus',
                    ]);
                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $e->getMessage(),
                    ]);
                }
            }



    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus.');
    }
}
