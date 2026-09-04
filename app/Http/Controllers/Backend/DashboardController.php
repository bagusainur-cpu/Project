<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Memanggil file: resources/views/backend/dashboard.blade.php
        return view('backend.dashboard');
    }
}