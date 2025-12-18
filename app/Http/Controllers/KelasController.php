<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Guru;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required',
            'wali_guru_id' => 'nullable|exists:gurus,id'
        ]);

        $kelas = Kelas::create($request->only(['nama_kelas', 'wali_guru_id']));

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil dibuat',
            'data' => $kelas
        ], 201);
    }

    public function read()
    {
        return response()->json(
            Kelas::with('wali', 'siswa')->get()
        );
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:kelas,id',
            'nama_kelas' => 'nullable',
            'wali_guru_id' => 'nullable|exists:gurus,id'
        ]);

        $kelas = Kelas::findOrFail($request->id);
        $kelas->update($request->only(['nama_kelas', 'wali_guru_id']));

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil diperbarui',
            'data' => $kelas
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:kelas,id'
        ]);

        Kelas::findOrFail($request->id)->delete();

        return response()->json(['message' => 'Kelas berhasil dihapus']);
    }
}
