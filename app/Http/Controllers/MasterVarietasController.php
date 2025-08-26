<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use App\Models\MKomoditas;
use App\Models\MVarietas;
use App\Models\MKarakteristik;
use App\Models\DTransaksi;

class MasterVarietasController extends Controller
{
    public function index(Request $request)
    {
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();
        $idk = $request->query('id_komoditas');
        $q   = trim((string) $request->query('q'));

        // ...
        $varietas = MVarietas::query()
    ->when($idk, fn($w) => $w->where('id_komoditas', $idk))
    ->when($q, function ($w) use ($q) {
        $like = '%'.strtolower($q).'%';
        $w->whereRaw('LOWER(nama_varietas) LIKE ?', [$like]);
    })
    ->whereExists(function ($sub) {
        $sub->select(DB::raw(1))
            ->from('d_transaksi as dt')
            ->whereColumn('dt.id_varietas', 'm_varietas.id_varietas');
    })
    ->with([
        'komoditas:id_komoditas,nama_komoditas',
        'statusRef:id_stat_varietas,status', // <— tambahkan ini
    ])
    ->withCount(['transaksi as jumlah_karakteristik' => function($q){
        $q->select(DB::raw('COUNT(DISTINCT id_karakteristik)'));
    }])
    ->orderBy('nama_varietas')
    ->paginate(15)
    ->appends($request->query());
// ...


        return view('master.varietas.index', compact('komoditas','varietas','idk','q'));
    }

    public function edit($id, Request $request)
    {
        $var = MVarietas::findOrFail($id);
        $id_komoditas  = (int) $var->id_komoditas;
        $id_varietas   = (int) $var->id_varietas;
        $nama_varietas = $var->nama_varietas;
        $tgl_input     = now()->format('Y-m-d');

        $karRaw = MKarakteristik::where('id_komoditas', $id_komoditas)
            ->orderBy('jenis_karakteristik')->orderBy('id_karakteristik')
            ->get();

        $ekspresiByKar = DB::table('d_transaksi')
            ->select(
                'id_karakteristik',
                'ekspresi',
                DB::raw("COALESCE(note,'') AS no_note"),
                DB::raw("COALESCE(varietas_contoh,'') AS varietas_contoh")
            )
            ->where('id_komoditas', $id_komoditas)
            ->whereNotNull('ekspresi')
            ->groupBy('id_karakteristik','ekspresi','note','varietas_contoh')
            ->get()
            ->groupBy('id_karakteristik');

        $karakteristik = $karRaw->map(function($k) use($ekspresiByKar){
            $k->ekspresi_list = $ekspresiByKar->get($k->id_karakteristik, collect())
                ->map(fn($r) => (object)[
                    'ekspresi'        => $r->ekspresi,
                    'no_note'         => $r->no_note,
                    'varietas_contoh' => $r->varietas_contoh,
                ])->values();
            return $k;
        })->groupBy('jenis_karakteristik');

        $existingRows = DTransaksi::where('id_komoditas',$id_komoditas)
            ->where('id_varietas',$id_varietas)
            ->get()->keyBy('id_karakteristik');

        $existing = [];
        foreach ($existingRows as $row){
            $existing[$row->id_karakteristik] = [
                'ekspresi'        => $row->ekspresi ?? '',
                'note'            => $row->note ?? '',
                'keterangan'      => $row->keterangan ?? '',
                'varietas_contoh' => $row->varietas_contoh ?? '',
                'foto_url'        => $row->foto ? Storage::url($row->foto) : null,
                'foto_path'       => $row->foto,
            ];
        }

        $table = 'm_status_varietas';
        if (Schema::hasColumn($table, 'status_varietas')) {
            $PVT_ID = (int) DB::table($table)->whereRaw("LOWER(status_varietas) = 'pvt'")->value('id_stat_varietas');
        } elseif (Schema::hasColumn($table, 'nama_status')) {
            $PVT_ID = (int) DB::table($table)->whereRaw("LOWER(nama_status) = 'pvt'")->value('id_stat_varietas');
        } else {
            $PVT_ID = -1;
        }

        $id_stat_varietas = (int) ($request->query('id_stat_varietas') ?? 0);
        $pemilik_varietas = (string) ($request->query('pemilik_varietas') ?? '');

        return view('master.varietas.edit_grid', compact(
            'id_komoditas','id_varietas','nama_varietas','tgl_input',
            'karakteristik','existing','PVT_ID','id_stat_varietas','pemilik_varietas'
        ));
    }

    public function update($id, Request $request)
    {
        $request->validate([
            'id_komoditas'      => 'required|integer|exists:m_komoditas,id_komoditas',
            'nama_varietas'     => 'required|string|min:2|max:200',
            'tgl_input'         => 'required|date',
            'no_sertifikat'     => 'nullable|string|max:120',
            'data'              => 'required|array'
        ]);

        $fileRules = [];
        foreach (array_keys($request->input('data', [])) as $karId) {
            $fileRules["data.$karId.foto"] = 'nullable|image|mimes:jpeg,png,webp|max:3072';
        }
        if (!empty($fileRules)) {
            $request->validate($fileRules);
        }

        $var = MVarietas::findOrFail($id);
        $var->nama_varietas = trim($request->nama_varietas);
        $var->save();

        $idKom = (int) $request->id_komoditas;
        $idVar = (int) $var->id_varietas;

        foreach ($request->data as $idKar => $row) {
            $ekspresi        = trim($row['ekspresi'] ?? '');
            $note            = trim($row['note'] ?? '');
            $keterangan      = trim($row['keterangan'] ?? '');
            $varietasContoh  = trim($row['varietas_contoh'] ?? '');
            $hapusFoto       = !empty($row['hapus_foto']);
            $fotoExisting    = $row['foto_existing'] ?? null;
            $fotoPathToSave  = $fotoExisting;

            $fotoFile = $request->file("data.$idKar.foto");

            if ($fotoFile) {
                if ($fotoExisting && Storage::disk('public')->exists($fotoExisting)) {
                    Storage::disk('public')->delete($fotoExisting);
                }
                $fotoPathToSave = $fotoFile->store('foto', 'public');
            } elseif ($hapusFoto) {
                if ($fotoExisting && Storage::disk('public')->exists($fotoExisting)) {
                    Storage::disk('public')->delete($fotoExisting);
                }
                $fotoPathToSave = null;
            }

            DTransaksi::updateOrCreate(
                [
                    'id_komoditas'     => $idKom,
                    'id_varietas'      => $idVar,
                    'id_karakteristik' => (int) $idKar,
                ],
                [
                    'tgl_input'       => $request->tgl_input,
                    'ekspresi'        => $ekspresi ?: null,
                    'note'            => $note ?: null,
                    'keterangan'      => $keterangan ?: null,
                    'varietas_contoh' => $varietasContoh ?: null,
                    'foto'            => $fotoPathToSave,
                    'no_sertifikat'   => $request->no_sertifikat ?: null,
                ]
            );
        }

        return redirect()
            ->route('master.varietas.index')
            ->with('success', 'Master Varietas berhasil diperbarui.');
    }
}
