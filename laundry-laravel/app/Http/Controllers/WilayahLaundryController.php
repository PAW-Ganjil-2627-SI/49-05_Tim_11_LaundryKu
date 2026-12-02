<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WilayahLaundryController extends Controller
{
    public function index()
    {
        $response = Http::get('https://www.emsifa.com/api-wilayah-indonesia/api/regencies/32.json');
        $json = $response->json();

        $provinsi = 'Jawa Barat (Kode Wilayah: 32)';
        $daftarWilayah = $json;

        return view('wilayah', compact('provinsi', 'daftarWilayah'));
    }
}