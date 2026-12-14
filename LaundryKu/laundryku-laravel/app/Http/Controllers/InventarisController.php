<?php

namespace App\Http\Controllers;

use App\Models\Inventaris;
use Illuminate\Http\Request;

class InventarisController extends Controller
{
    private function rules(): array
    {
        return [
            'nama_barang' => 'required|string|max:255',
            'merek' => 'required|string|max:255',
            'kapasitas' => 'required|string|max:255',
            'status_operasional' => 'required|string|max:255',
        ];
    }

    public function index()
    {
        $data = Inventaris::orderByDesc('id')->get();

        return view('inventaris.index', compact('data'));
    }

    public function create()
    {
        return view('inventaris.create');
    }

    public function store(Request $request)
    {
        Inventaris::create(
            $request->validate($this->rules())
        );

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Inventaris $inventaris)
    {
        return view('inventaris.edit', compact('inventaris'));
    }

    public function update(Request $request, Inventaris $inventaris)
    {
        if ($request->user()->hasRole('admin')) {
            $data = $request->validate($this->rules());
        } else {
            $data = $request->validate([
                'status_operasional' => 'required|string|max:255',
            ]);
        }

        $inventaris->update($data);

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data berhasil diperbarui!');
    }

    public function laporan()
    {
        $total = Inventaris::count();

        $perStatus = Inventaris::selectRaw(
            'status_operasional, COUNT(*) as jumlah'
        )
            ->groupBy('status_operasional')
            ->orderByDesc('jumlah')
            ->get();

        return view(
            'inventaris.laporan',
            compact('total', 'perStatus')
        );
    }

    public function destroy(Inventaris $inventaris)
    {
        $inventaris->delete();

        return redirect()
            ->route('inventaris.index')
            ->with('success', 'Data berhasil dihapus!');
    }
}
