<?php

namespace App\Http\Controllers;

use App\Models\Galery;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $data = [
            'title'     =>  'Dashboard',
            'konfigurasi' => Konfigurasi::first(),
            'galery' => Galery::all(),
        ];
        return view('dashboard', $data);
    }
}
