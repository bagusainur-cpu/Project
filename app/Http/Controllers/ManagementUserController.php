<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ManagementUserController extends Controller
{
    /**
     * ACARA 15: Menampilkan Dashboard (Request View)
     * Sesuai modul halaman 39-40
     */
    public function index()
{
    $nama = "Bagus";
    $pelajaran = ["Algoritma & Pemrograman", "Kalkulus", "Pemrograman Web"];

    // Penulisan yang benar: nama variabel di dalam kutip tanpa $
    return view('home', compact('nama', 'pelajaran'));
}
    //public function index()
    //{
        // Pastikan folder 'resources/views/backend' dan file 'dashboard.blade.php' sudah ada
        //return view('backend.dashboard');
    //}

    /**
     * ACARA 16: Mengolah data (Request) dan memberikan jawaban (Response JSON)
     * Sesuai modul halaman 40
     */
    public function store(Request $request)
    {
        // 1. Mengambil data input (Request)
        // Gunakan 'nama' karena di file dashboard kita pakai name="nama"
        $nama = $request->input('nama');

        // 2. Memberikan balikan data (Response) dalam format JSON
        return response()->json([
            'status' => 'Sukses',
            'pesan' => 'Data Request berhasil diterima oleh Controller',
            'nama_user' => $nama,
            'metode_http' => $request->method(),
            'waktu_eksekusi' => date('Y-m-d H:i:s')
        ]);
    }

    // Method tambahan sesuai standar Resource Controller (Opsional untuk Acara 15-16)
    public function create()
    {
        return "Halaman Form Tambah User";
    }
}