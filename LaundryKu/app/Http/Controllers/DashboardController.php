<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use App\Models\Inventaris;
use App\Models\Pengaduan;
use App\Models\LayananTarif;

class DashboardController extends Controller
{
    public function index()
    {
        // Total data pelanggan
        $totalPelanggan = Biodata::count();

        // Total data inventaris
        $totalInventaris = Inventaris::count();

        // Total data pengaduan
        $totalPengaduan = Pengaduan::count();

        // Total pengaduan pending
        $pengaduanPending = Pengaduan::where(
            'status',
            'Pending'
        )->count();

        // Total data layanan dan tarif
        $totalLayananTarif = LayananTarif::count();

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalInventaris',
            'totalPengaduan',
            'pengaduanPending',
            'totalLayananTarif'
        ));
    }
}

