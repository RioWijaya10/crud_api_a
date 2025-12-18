<?php

namespace App\Http\Controllers;

use App\Models\Siswa;
use Illuminate\Http\Request;

class SiswaController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nis' => 'required|unique:siswas,nis',
            'kelas_id' => 'nullable|exists:kelas,id'
        ]);

        $siswa = Siswa::create($request->only(['nama', 'nis', 'kelas_id']));

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil dibuat',
            'data' => $siswa
        ], 201);
    }

    public function read()
    {
        return response()->json(
            Siswa::with('kelas.wali')->get()
        );
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:siswas,id',
            'nama' => 'nullable',
            'nis' => 'nullable|unique:siswas,nis,' . $request->id,
            'kelas_id' => 'nullable|exists:kelas,id'
        ]);

        $siswa = Siswa::findOrFail($request->id);
        $siswa->update($request->only(['nama', 'nis', 'kelas_id']));

        return response()->json([
            'success' => true,
            'message' => 'Siswa berhasil diperbarui',
            'data' => $siswa
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:siswas,id'
        ]);

        Siswa::findOrFail($request->id)->delete();

        return response()->json(['message' => 'Siswa berhasil dihapus']);
    }
}
