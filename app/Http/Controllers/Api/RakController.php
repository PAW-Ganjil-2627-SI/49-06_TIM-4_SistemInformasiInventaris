<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Rak;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class RakController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar data rak gudang',
            'data'    => Rak::all(),
        ], 200);
    }

    public function show($id)
    {
        $rak = Rak::find($id);

        if (!$rak) {
            return response()->json([
                'success' => false,
                'message' => 'Data rak tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data rak',
            'data'    => $rak,
        ], 200);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'kode_rak'  => 'required|string|max:50',
            'nama_rak'  => 'required|string|max:100',
            'lokasi'    => 'nullable|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $rak = Rak::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data rak berhasil ditambahkan',
            'data'    => $rak,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $rak = Rak::find($id);

        if (!$rak) {
            return response()->json([
                'success' => false,
                'message' => 'Data rak tidak ditemukan',
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'kode_rak'  => 'sometimes|required|string|max:50',
            'nama_rak'  => 'sometimes|required|string|max:100',
            'lokasi'    => 'nullable|string|max:100',
            'kapasitas' => 'nullable|integer|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors'  => $validator->errors(),
            ], 422);
        }

        $rak->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Data rak berhasil diperbarui',
            'data'    => $rak,
        ], 200);
    }

    public function destroy($id)
    {
        $rak = Rak::find($id);

        if (!$rak) {
            return response()->json([
                'success' => false,
                'message' => 'Data rak tidak ditemukan',
            ], 404);
        }

        $rak->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data rak berhasil dihapus',
        ], 200);
    }
}