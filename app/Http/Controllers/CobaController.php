<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CobaController extends Controller
{
 public function index(Request $request)
    {
        if($request->segment(2) !== null)
        {
            $nama = $request->segment(2);
            echo $nama;
        } else {
            // Ganti 404 jadi 403 (Forbidden) 
            abort(403); 
        }
    }
}