<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    // 1. Membuat Session (Yang tadi sudah dibuat)
    public function create(Request $request)
    {
        $request->session()->put('nama', 'Politeknik Negeri Jember');
        echo "Data telah ditambahkan ke session.";
    }

    // 2. Menampilkan Session (Baru - Sesuai gambar)
    public function show(Request $request)
    {
        if ($request->session()->has('nama')) {
            echo $request->session()->get('nama');
        } else {
            echo 'Tidak ada data dalam session.';
        }
    }

    // 3. Menghapus Session (Baru - Sesuai gambar)
    public function delete(Request $request)
    {
        $request->session()->forget('nama');
        echo "Data telah dihapus dari session.";
    }
}