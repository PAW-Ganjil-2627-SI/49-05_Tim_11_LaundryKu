<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class PengaduanController extends Controller
{
    public function daftar()
    {
        $pengaduan = Pengaduan::orderByDesc('id')->get();

        return view('pengaduan.daftar', compact('pengaduan'));
    }

    public function index()
    {
        return view('pengaduan.index');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'kategori' => 'required|in:Pakaian Hilang,Pakaian Rusak,Keterlambatan,Pelayanan',
            'deskripsi' => 'required|string|max:200',
        ]);

        $data['status'] = 'Pending';

        Pengaduan::create($data);

        return redirect()
            ->route('pengaduan.daftar')
            ->with('success', 'Pengaduan berhasil dikirim.');
    }

    public function edit(Pengaduan $pengaduan)
    {
        return view('pengaduan.edit', compact('pengaduan'));
    }

    public function update(Request $request, Pengaduan $pengaduan)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:50',
            'kategori' => 'required|in:Pakaian Hilang,Pakaian Rusak,Keterlambatan,Pelayanan',
            'deskripsi' => 'required|string|max:200',
        ]);

        if ($request->user()->hasRole('admin')) {
            $status = $request->validate([
                'status' => 'required|in:Pending,Diproses,Selesai',
            ]);

            $data['status'] = $status['status'];
        }

        $pengaduan->update($data);

        return redirect()
            ->route('pengaduan.daftar')
            ->with('success', 'Pengaduan berhasil diperbarui.');
    }

    public function destroy(Pengaduan $pengaduan)
    {
        $pengaduan->delete();

        return redirect()
            ->route('pengaduan.daftar')
            ->with('success', 'Pengaduan berhasil dihapus.');
    }
}

