<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pendidikan;

class PendidikanController extends Controller
{
    /**
     * Menampilkan semua data pendidikan.
     */
    public function index()
    {
        $pendidikan = Pendidikan::get();
        return view('backend.pendidikan.index', compact('pendidikan'));
    }

    /**
     * Menampilkan form tambah data.
     */
    public function create()
    {
        $pendidikan = null;
        return view('backend.pendidikan.create', compact('pendidikan'));
    }

    /**
     * Menyimpan data baru ke database.
     */
    public function store(Request $request)
    {
        Pendidikan::create($request->all());

        return redirect()->route('pendidikan.index')
                        ->with('success', 'Data Pendidikan baru telah berhasil disimpan.');
    }

    /**
     * Menampilkan form edit berdasarkan ID.
     */
    public function edit(Pendidikan $pendidikan)
    {
        return view('backend.pendidikan.create', compact('pendidikan'));
    }

    /**
     * Memperbarui data yang sudah ada.
     */
    public function update(Request $request, Pendidikan $pendidikan)
    {
        $pendidikan->update($request->all());

        return redirect()->route('pendidikan.index')
                        ->with('success', 'Pendidikan berhasil diperbaharui.');
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(Pendidikan $pendidikan)
    {
        $pendidikan->delete();

        return redirect()->route('pendidikan.index')
                        ->with('success', 'Data Pendidikan berhasil dihapus');
    }
}