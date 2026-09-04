<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PegawaiController extends Controller
{
    // 1. Menangkap data melalui Segment
    public function index(Request $request)
    {
        return $request->segment(2);
    }

    // 2. Menampilkan halaman formulir
    public function formulir()
    {
        return view('formulir');
    }

    // 3. Memproses data dari inputan form dengan VALIDASI (Acara 18)
    public function proses(Request $request)
    {
        // Membuat pesan error kustom (Opsional agar lebih user-friendly)
        $messages = [
            'required' => 'Input :attribute wajib diisi!',
            'min'      => 'Input :attribute harus diisi minimal :min karakter!',
            'max'      => 'Input :attribute harus diisi maksimal :max karakter!',
        ];

        // Menjalankan fungsi validasi
        $this->validate($request, [
            'nama'   => 'required|min:5|max:20',
            'alamat' => 'required'
        ], $messages);

        // Jika lolos validasi, kode di bawah ini akan dijalankan
        $nama = $request->input('nama');
        $alamat = $request->input('alamat');

        return "Nama : " . $nama . ", Alamat : " . $alamat;
    }
}