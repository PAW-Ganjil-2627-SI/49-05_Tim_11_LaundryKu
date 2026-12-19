<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class CuacaController extends Controller
{
    public function index()
    {
        $lokasi = [];
        $prakiraan = [];
        $error = null;

        try {

            $response = Http::timeout(20)
                ->acceptJson()
                ->get('https://api.bmkg.go.id/publik/prakiraan-cuaca', [
                    'adm4' => '32.04.12.2005'
                ]);

            if (!$response->successful()) {
                $error = 'Gagal mengambil data cuaca dari BMKG. Silakan coba kembali nanti.';
            } else {

                $json = $response->json();

                $lokasi = $json['lokasi'] ?? [];

                foreach ($json['data'] ?? [] as $data) {

                    foreach ($data['cuaca'] ?? [] as $kelompok) {

                        // Jika data cuaca langsung berbentuk satu objek
                        if (isset($kelompok['local_datetime'])) {

                            $prakiraan[] = $kelompok;

                        } else {

                            // Jika data cuaca berbentuk kelompok array
                            foreach ($kelompok as $cuaca) {

                                if (isset($cuaca['local_datetime'])) {
                                    $prakiraan[] = $cuaca;
                                }

                            }
                        }
                    }
                }

                if (empty($prakiraan)) {
                    $error = 'Data prakiraan cuaca belum tersedia untuk lokasi ini.';
                }
            }

        } catch (\Throwable $e) {

            Log::error('Kesalahan API BMKG: ' . $e->getMessage());

            $error = 'Tidak dapat terhubung ke layanan BMKG. Periksa koneksi internet Anda.';
        }

        return view('cuaca.index', compact(
            'lokasi',
            'prakiraan',
            'error'
        ));
    }
}
