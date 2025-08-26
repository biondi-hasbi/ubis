<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MKomoditas;

class MasterKomoditasController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $komoditas = MKomoditas::query()
            ->when($q, function ($w) use ($q) {
                $like = '%'.strtolower($q).'%';
                $w->whereRaw('LOWER(nama_komoditas) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(botanical_name, \'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(english_name, \'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(ppu, \'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(no_pvt, \'\')) LIKE ?', [$like]);
            })
            ->orderBy('nama_komoditas')
            ->paginate(12)
            ->appends($request->query());

        return view('master.komoditas.index', compact('komoditas','q'));
    }

    public function create()
    {
        $komoditas = new MKomoditas();
        return view('master.komoditas.create', compact('komoditas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama_komoditas' => 'required|string|min:2|max:200',
            'ppu'            => 'nullable|string|max:200',
            'botanical_name' => 'nullable|string|max:200',
            'english_name'   => 'nullable|string|max:200',
            'no_pvt'         => 'nullable|string|max:100',
            'tanggal'        => 'nullable|date',
            'adendum_baru'   => 'nullable|string|max:500',
        ]);

        MKomoditas::create($data);
        return redirect()->route('master.komoditas.index')->with('success','Komoditas berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $komoditas = MKomoditas::findOrFail($id);
        return view('master.komoditas.edit', compact('komoditas'));
    }

    public function update(Request $request, $id)
    {
        $komoditas = MKomoditas::findOrFail($id);

        $data = $request->validate([
            'nama_komoditas' => 'required|string|min:2|max:200',
            'ppu'            => 'nullable|string|max:200',
            'botanical_name' => 'nullable|string|max:200',
            'english_name'   => 'nullable|string|max:200',
            'no_pvt'         => 'nullable|string|max:100',
            'tanggal'        => 'nullable|date',
            'adendum_baru'   => 'nullable|string|max:500',
        ]);

        $komoditas->update($data);
        return redirect()->route('master.komoditas.index')->with('success','Komoditas berhasil diperbarui.');
    }
}
