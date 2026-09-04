<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function store(Request $request)
    {
        $nama = $request->nama;

        return view('backend.hasil', compact('nama'));
    }
}