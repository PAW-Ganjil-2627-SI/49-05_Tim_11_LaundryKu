<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use App\Models\Inventaris;
use App\Models\Pengaduan;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPelanggan = Biodata::count();

        $totalInventaris = Inventaris::count();

        $totalPengaduan = Pengaduan::count();

        $pengaduanPending = Pengaduan::where(
            'status',
            'Pending'
        )->count();

        return view('dashboard.index', compact(
            'totalPelanggan',
            'totalInventaris',
            'totalPengaduan',
            'pengaduanPending'
        ));
    }
}

