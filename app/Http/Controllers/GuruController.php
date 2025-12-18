<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use Illuminate\Http\Request;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'nip' => 'required|unique:gurus,nip'
        ]);

        $guru = Guru::create($request->only(['nama', 'nip']));

        return response()->json([
            'success' => true,
            'message' => 'Guru berhasil dibuat',
            'data' => $guru
        ], 201);
    }

    public function read()
    {
        return response()->json(Guru::all());
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:gurus,id',
            'nama' => 'nullable',
            'nip' => 'nullable|unique:gurus,nip,' . $request->id,
        ]);

        $guru = Guru::findOrFail($request->id);
        $guru->update($request->only(['nama', 'nip']));

        return response()->json([
            'success' => true,
            'message' => 'Guru berhasil diperbarui',
            'data' => $guru
        ]);
    }

    public function delete(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:gurus,id'
        ]);

        Guru::findOrFail($request->id)->delete();

        return response()->json(['message' => 'Guru berhasil dihapus']);
    }
}
