<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class CuacaController extends Controller
{
    public function index()
    {
        $url = 'https://api.bmkg.go.id/publik/prakiraan-cuaca';

        $response = Http::timeout(20)->get($url, [
            'adm4' => '32.04.12.2005'
        ]);

        if (!$response->successful()) {
            return view('cuaca.index', [
                'lokasi' => [],
                'prakiraan' => [],
                'error' => 'Gagal mengambil data cuaca dari BMKG.'
            ]);
        }

        $json = $response->json();

        $lokasi = $json['lokasi'] ?? [];
        $prakiraan = [];

        foreach ($json['data'] ?? [] as $data) {

            foreach ($data['cuaca'] ?? [] as $kelompok) {

                if (isset($kelompok['local_datetime'])) {
                    $prakiraan[] = $kelompok;
                }

                else {
                    foreach ($kelompok as $cuaca) {
                        if (isset($cuaca['local_datetime'])) {
                            $prakiraan[] = $cuaca;
                        }
                    }
                }
            }
        }

        return view('cuaca.index', [
            'lokasi' => $lokasi,
            'prakiraan' => $prakiraan,
            'error' => null
        ]);
    }
}

