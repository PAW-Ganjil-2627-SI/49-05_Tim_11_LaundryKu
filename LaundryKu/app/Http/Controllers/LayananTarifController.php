<?php

namespace App\Http\Controllers;

use App\Models\LayananTarif;
use Illuminate\Http\Request;

class LayananTarifController extends Controller
{
    // MENAMPILKAN DAFTAR LAYANAN
    // ADMIN SAJA
    public function index(Request $request)
    {
        $layanan = LayananTarif::query()
            ->when($request->filled('cari'), function ($query) use ($request) {
                $cari = $request->cari;

                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('no_telp', 'like', "%{$cari}%")
                      ->orWhere('paket_cuci', 'like', "%{$cari}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        // Menghitung total layanan
        $totalLayanan = LayananTarif::count();

        // Menghitung total tarif
        $totalPendapatan = LayananTarif::sum('tarif');

        return view('LayananTarif.index', compact(
            'layanan',
            'totalLayanan',
            'totalPendapatan'
        ));
    }


    // MENAMPILKAN FORM TAMBAH
    // ADMIN DAN CUSTOMER
    public function create()
    {
        return view('LayananTarif.form');
    }


    // MENYIMPAN DATA BARU
    // ADMIN DAN CUSTOMER
    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'paket_cuci' => 'required|string|max:100',
            'tarif' => 'required|integer|min:0',
        ]);

        LayananTarif::create($data);

        // Redirect berdasarkan role
        if ($request->user()->role === 'admin') {
            return redirect()
                ->route('layanan_tarif.index')
                ->with('success', 'Data layanan berhasil ditambahkan.');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Data layanan berhasil ditambahkan.');
    }


    // MENAMPILKAN FORM EDIT
    // ADMIN DAN CUSTOMER
    public function edit($id)
    {
        $layananTarif = LayananTarif::findOrFail($id);

        return view('LayananTarif.edit', compact('layananTarif'));
    }


    // MEMPERBARUI DATA
    // ADMIN DAN CUSTOMER
    public function update(Request $request, $id)
    {
        $layananTarif = LayananTarif::findOrFail($id);

        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telp' => 'required|string|max:20',
            'paket_cuci' => 'required|string|max:100',
            'tarif' => 'required|integer|min:0',
        ]);

        $layananTarif->update($data);

        // Redirect berdasarkan role
        if ($request->user()->role === 'admin') {
            return redirect()
                ->route('layanan_tarif.index')
                ->with('success', 'Data layanan berhasil diperbarui.');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Data layanan berhasil diperbarui.');
    }


    // MENGHAPUS DATA
    // ADMIN SAJA
    public function destroy($id)
    {
        $layananTarif = LayananTarif::findOrFail($id);

        $layananTarif->delete();

        return redirect()
            ->route('layanan_tarif.index')
            ->with('success', 'Data layanan berhasil dihapus.');
    }
}
