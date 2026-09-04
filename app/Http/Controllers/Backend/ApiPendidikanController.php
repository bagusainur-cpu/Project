<?php

namespace App\Http\Controllers\Backend;

use App\Models\Pendidikan;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;

class ApiPendidikanController extends Controller
{
    public function getAll()
    {
        $pendidikan = Pendidikan::all();
        return Response::json($pendidikan, 200);
    }

    public function getPen($id)
    {
    $pendidikan = Pendidikan::find($id);

    return Response::json($pendidikan, 200);
    }

    public function createPen(Request $request)
    {
    Pendidikan::create($request->all());

    return response()->json([
        'status' => 'ok',
        'message' => 'Pendidikan berhasil ditambahkan!'
    ], 201);
    }
    public function updatePen(Request $request, $id)
    {
 
    $pendidikan = Pendidikan::find($id);

    if (!$pendidikan) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    $pendidikan->update($request->all());

    return response()->json([
        'status' => 'ok',
        'message' => 'Pendidikan berhasil dirubah!'
    ], 200); 
    }
    public function deletePen($id)
    {
    // 1. Cari data berdasarkan ID
    $pendidikan = Pendidikan::find($id);

    // 2. Jika data tidak ada, kirim pesan error 404
    if (!$pendidikan) {
        return response()->json([
            'status' => 'error',
            'message' => 'Data tidak ditemukan'
        ], 404);
    }

    // 3. Hapus data
    $pendidikan->delete(); // atau bisa menggunakan Pendidikan::destroy($id);

    // 4. Kirim respon sukses
    return response()->json([
        'status' => 'ok',
        'message' => 'Pendidikan berhasil dihapus!'
    ], 200);
    }
}