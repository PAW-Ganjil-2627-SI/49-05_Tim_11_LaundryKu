<?php

namespace App\Http\Controllers;

use App\Models\Biodata;
use Illuminate\Http\Request;

class BiodataController extends Controller
{
    public function index()
    {
        return view('Biodata.index');
    }

    public function daftar()
    {
        $biodata = Biodata::orderByDesc('no')->get();

        return view('Biodata.daftar', compact('biodata'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'catatan_khusus' => 'nullable|string|max:255',
        ]);

        $data['catatan_khusus'] =
            $data['catatan_khusus'] ?? '-';

        Biodata::create($data);

        return redirect()
            ->route('biodata.daftar')
            ->with('success', 'Data customer berhasil ditambahkan.');
    }

    public function edit(Biodata $biodata)
    {
        return view('Biodata.edit', compact('biodata'));
    }

    public function update(Request $request, Biodata $biodata)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:100',
            'no_telepon' => 'required|string|max:20',
            'alamat' => 'required|string|max:255',
            'catatan_khusus' => 'nullable|string|max:255',
        ]);

        $data['catatan_khusus'] =
            $data['catatan_khusus'] ?? '-';

        $biodata->update($data);

        return redirect()
            ->route('biodata.daftar')
            ->with('success', 'Data customer berhasil diperbarui.');
    }

    public function destroy(Biodata $biodata)
    {
        $biodata->delete();

        return redirect()
            ->route('biodata.daftar')
            ->with('success', 'Data customer berhasil dihapus.');
    }
}

