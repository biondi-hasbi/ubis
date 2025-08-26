<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Models\MKomoditas;
use App\Models\MKarakteristik;
use App\Models\MEkspresi;

class MasterEkspresiController extends Controller
{
    /**
     * LIST + FILTER
     * - Filter berjenjang: komoditas -> karakteristik
     * - Pencarian teks (no_note, ekspresi, eng_ekspresi, varietas_contoh, inbrida_contoh)
     */
    public function index(Request $request)
    {
        $idKom = $request->query('id_komoditas');       // filter komoditas
        $idKar = $request->query('id_karakteristik');   // filter karakteristik
        $q     = trim((string) $request->query('q'));

        // List komoditas untuk dropdown
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();

        // List karakteristik dibatasi oleh komoditas jika ada
        $karakteristikQuery = MKarakteristik::query()->orderBy('nama_karakteristik');
        if ($idKom) {
            $karakteristikQuery->where('id_komoditas', $idKom);
        }
        $karakteristik = $karakteristikQuery->with('komoditas')->get();

        // Data ekspresi + filter berjenjang
        $data = MEkspresi::query()
            // jika pilih komoditas saja (tanpa karakteristik), batasi via relasi whereHas
            ->when($idKom && !$idKar, function ($w) use ($idKom) {
                $w->whereHas('karakteristik', fn($q) => $q->where('id_komoditas', $idKom));
            })
            // jika pilih karakteristik, batasi langsung
            ->when($idKar, fn($w) => $w->where('id_karakteristik', $idKar))
            // pencarian teks (kelompokkan agar AND/OR rapi)
            ->when($q, function ($w) use ($q) {
                $like = '%'.strtolower($q).'%';
                $w->where(function($qq) use ($like) {
                    $qq->whereRaw('LOWER(COALESCE(no_note,\'\')) LIKE ?', [$like])
                       ->orWhereRaw('LOWER(COALESCE(ekspresi,\'\')) LIKE ?', [$like])
                       ->orWhereRaw('LOWER(COALESCE(eng_ekspresi,\'\')) LIKE ?', [$like])
                       ->orWhereRaw('LOWER(COALESCE(varietas_contoh,\'\')) LIKE ?', [$like])
                       ->orWhereRaw('LOWER(COALESCE(inbrida_contoh,\'\')) LIKE ?', [$like]);
                });
            })
            ->with(['karakteristik.komoditas'])
            ->orderBy('id_karakteristik')
            ->orderBy('ekspresi')
            ->paginate(15)
            ->appends($request->query());

        return view('master.ekspresi.index', compact(
            'komoditas', 'karakteristik', 'data', 'idKom', 'idKar', 'q'
        ));
    }

    /**
     * FORM CREATE
     */
    public function create()
    {
        $karakteristik = MKarakteristik::with('komoditas')->orderBy('nama_karakteristik')->get();
        $row = new MEkspresi();
        return view('master.ekspresi.create', compact('karakteristik','row'));
    }

    /**
     * SIMPAN CREATE
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'id_karakteristik' => 'required|integer|exists:m_karakteristik,id_karakteristik',
            'no_note'          => 'nullable|string|max:120',
            'ekspresi'         => 'required|string|max:200',
            'eng_ekspresi'     => 'nullable|string|max:200',
            'varietas_contoh'  => 'nullable|string|max:200',
            'inbrida_contoh'   => 'nullable|string|max:200',
        ]);

        // Unik per karakteristik: kombinasi (ekspresi, no_note)
        $request->validate([
            'ekspresi' => [
                'required','string','max:200',
                Rule::unique('m_ekspresi','ekspresi')
                    ->where('id_karakteristik', $data['id_karakteristik'])
                    ->where('no_note', $data['no_note'] ?? null),
            ]
        ]);

        MEkspresi::create($data);

        return redirect()->route('master.ekspresi.index')->with('success','Ekspresi berhasil ditambahkan.');
    }

    /**
     * FORM EDIT
     */
    public function edit($id)
    {
        $row = MEkspresi::findOrFail($id);
        $karakteristik = MKarakteristik::with('komoditas')->orderBy('nama_karakteristik')->get();
        return view('master.ekspresi.edit', compact('row','karakteristik'));
    }

    /**
     * SIMPAN EDIT
     */
    public function update(Request $request, $id)
{
    $row = MEkspresi::findOrFail($id);

    $data = $request->validate([
        'id_karakteristik' => 'required|integer|exists:m_karakteristik,id_karakteristik',
        'no_note'          => 'nullable|string|max:120',
        'ekspresi'         => 'required|string|max:200',
        'eng_ekspresi'     => 'nullable|string|max:200',
        'varietas_contoh'  => 'nullable|string|max:200',
        'inbrida_contoh'   => 'nullable|string|max:200',
    ]);

    // Unik per karakteristik: kombinasi (ekspresi, no_note), abaikan baris sendiri
    $request->validate([
        'ekspresi' => [
            'required','string','max:200',
            Rule::unique('m_ekspresi','ekspresi')
                ->where('id_karakteristik', $data['id_karakteristik'])
                ->where('no_note', $data['no_note'] ?? null)
                ->ignore($row->id_note, 'id_note'),
        ]
    ]);

    $row->update($data);

    // bawa kembali filter aktif agar index tetap ter-filter
    $params = $request->only(['id_komoditas','id_karakteristik','q']);

    return redirect()
        ->route('master.ekspresi.index', $params)
        ->with('success','Ekspresi berhasil diperbarui.');
}


}
