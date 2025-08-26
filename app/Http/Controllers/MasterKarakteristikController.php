<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\MKomoditas;
use App\Models\MKarakteristik;

class MasterKarakteristikController extends Controller
{
    public function index(Request $request)
    {
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();
        $idk = $request->query('id_komoditas');
        $q   = trim((string) $request->query('q'));

        $data = MKarakteristik::query()
            ->when($idk, fn($w) => $w->where('id_komoditas', $idk))
            ->when($q, function ($w) use ($q) {
                $like = '%'.strtolower($q).'%';
                $w->whereRaw('LOWER(nama_karakteristik) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(jenis_karakteristik,\'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(kode_pengamatan,\'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(stage,\'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(eng_nama_karateristik,\'\')) LIKE ?', [$like])
                  ->orWhereRaw('LOWER(COALESCE(nomor_ppu,\'\')) LIKE ?', [$like]); // <-- tambah pencarian nomor_ppu
            })
            ->with('komoditas')
            ->orderBy('id_komoditas')
            ->orderBy('jenis_karakteristik')
            ->orderBy('nama_karakteristik')
            ->paginate(15)
            ->appends($request->query());

        return view('master.karakteristik.index', compact('komoditas','data','idk','q'));
    }

    public function create()
    {
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();
        $kar = new MKarakteristik();
        return view('master.karakteristik.create', compact('komoditas','kar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'id_komoditas'           => 'required|integer|exists:m_komoditas,id_komoditas',
            'nama_karakteristik'     => 'required|string|min:2|max:200',
            'jenis_karakteristik'    => 'nullable|string|max:120',
            'kode_pengamatan'        => 'nullable|string|max:120',
            'stage'                  => 'nullable|string|max:120',
            'eng_nama_karateristik'  => 'nullable|string|max:200',
            'pengelompok'            => 'nullable|in:0,1',
            'nomor_ppu'              => 'nullable|string|max:120', // <-- tambah validasi nomor_ppu
        ]);

        // Unik per komoditas + nama_karakteristik
        $request->validate([
            'nama_karakteristik' => [
                'required','string','min:2','max:200',
                Rule::unique('m_karakteristik','nama_karakteristik')
                    ->where('id_komoditas', $data['id_komoditas']),
            ],
        ]);

        $data['pengelompok'] = (int) ($data['pengelompok'] ?? 0);

        MKarakteristik::create($data);

        return redirect()
            ->route('master.karakteristik.index')
            ->with('success', 'Karakteristik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kar = MKarakteristik::findOrFail($id);
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();
        return view('master.karakteristik.edit', compact('kar','komoditas'));
    }

    public function update(Request $request, $id)
    {
        $kar = MKarakteristik::findOrFail($id);

        $data = $request->validate([
            'id_komoditas'           => 'required|integer|exists:m_komoditas,id_komoditas',
            'nama_karakteristik'     => 'required|string|min:2|max:200',
            'jenis_karakteristik'    => 'nullable|string|max:120',
            'kode_pengamatan'        => 'nullable|string|max:120',
            'stage'                  => 'nullable|string|max:120',
            'eng_nama_karateristik'  => 'nullable|string|max:200',
            'pengelompok'            => 'nullable|in:0,1',
            'nomor_ppu'              => 'nullable|string|max:120', // <-- tambah validasi nomor_ppu
        ]);

        // Unik per komoditas + nama_karakteristik (abaikan baris ini sendiri)
        $request->validate([
            'nama_karakteristik' => [
                'required','string','min:2','max:200',
                Rule::unique('m_karakteristik','nama_karakteristik')
                    ->where('id_komoditas', $data['id_komoditas'])
                    ->ignore($kar->id_karakteristik, 'id_karakteristik'),
            ],
        ]);

        $data['pengelompok'] = (int) ($data['pengelompok'] ?? 0);

        $kar->update($data);

        return redirect()
            ->route('master.karakteristik.index')
            ->with('success', 'Karakteristik berhasil diperbarui.');
    }

    // public function destroy($id)
    // {
    //     $kar = MKarakteristik::findOrFail($id);
    //     $kar->delete();
    //     return redirect()->route('master.karakteristik.index')->with('success','Karakteristik dihapus.');
    // }
}
