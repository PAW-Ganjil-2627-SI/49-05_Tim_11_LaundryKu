<?php

namespace App\\Http\\Controllers;

use Illuminate\\Support\\Facades\\Http;

class WilayahLaundryController extends Controller
{
    public function index()
    {
        $response = Http::timeout(15)->get('https://www.emsifa.com/api-wilayah-indonesia/api/regencies/32.json');
        if (!$response->successful()) {
            return view('wilayah', [
                'provinsi' => 'Jawa Barat (Kode Wilayah: 32)',
                'daftarWilayah' => [],
                'error' => 'Data wilayah belum dapat dimuat. Silakan coba beberapa saat lagi.',
            ]);
        }

        return view('wilayah', [
            'provinsi' => 'Jawa Barat (Kode Wilayah: 32)',
            'daftarWilayah' => $response->json() ?? [],
            'error' => null,
        ]);
    }
}
