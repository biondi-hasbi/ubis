<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MKomoditas;
use App\Models\MVarietas;
use App\Models\MKarakteristik;
use App\Models\DTransaksi;
use Illuminate\Support\Facades\DB;

class PerbandinganVarietasController extends Controller
{
    // Halaman utama dashboard
    public function index(Request $request)
    {
        $komoditas = MKomoditas::orderBy('nama_komoditas')->get();
        return view('dashboard.perbandingan', compact('komoditas'));
    }

    // AJAX: Ambil saran/usulan pembanding berdasarkan varietas utama
    public function saranPembanding(Request $request)
    {
        $request->validate([
            'id_komoditas' => 'required|integer',
            'id_varietas'  => 'required|integer',
        ]);

        // Pastikan varietas utama punya data & note tidak kosong
        $utamaAda = DTransaksi::where('id_komoditas', $request->id_komoditas)
            ->where('id_varietas',  $request->id_varietas)
            ->whereRaw("NULLIF(TRIM(note),'') IS NOT NULL")
            ->exists();

        if (!$utamaAda) {
            return response()->json(['saran' => []]);
        }

        // Subquery: tahun uji terbaru per varietas (dibatasi komoditas)
        $subTahun = DB::table('d_transaksi as dt')
            ->select('dt.id_varietas', DB::raw('MAX(dt.tahun_uji) AS tahun_uji_latest'))
            ->where('dt.id_komoditas', $request->id_komoditas)
            ->whereNotNull('dt.tahun_uji')
            ->groupBy('dt.id_varietas');

        // Kecocokan via self-join berdasarkan NOTE (case-insensitive), id_karakteristik sama
        $candidates = DB::table('d_transaksi as t_main')
            ->join('d_transaksi as t_cmp', function ($j) {
                $j->on('t_cmp.id_karakteristik', '=', 't_main.id_karakteristik')
                  ->whereRaw("LOWER(NULLIF(TRIM(t_cmp.note), '')) = LOWER(NULLIF(TRIM(t_main.note), ''))");
            })
            ->join('m_karakteristik as mk', 'mk.id_karakteristik', '=', 't_main.id_karakteristik')
            ->join('m_varietas as v', 'v.id_varietas', '=', 't_cmp.id_varietas')
            // CAST untuk Postgres: integer -> text
            ->leftJoin('m_status_varietas as sv', function ($join) {
                $join->on(DB::raw('sv.id_stat_varietas::text'), '=', DB::raw('v.id_stat_varietas'));
            })
            ->leftJoinSub($subTahun, 'ty', function ($join) {
                $join->on('ty.id_varietas', '=', 'v.id_varietas');
            })
            ->where('t_main.id_komoditas', $request->id_komoditas)
            ->where('t_cmp.id_komoditas',  $request->id_komoditas)
            ->where('t_main.id_varietas',  $request->id_varietas)
            ->where('t_cmp.id_varietas', '!=', $request->id_varietas)
            ->whereRaw("NULLIF(TRIM(t_main.note),'') IS NOT NULL")
            ->whereRaw("NULLIF(TRIM(t_cmp.note),'') IS NOT NULL")
            ->groupBy(
                't_cmp.id_varietas',
                'v.nama_varietas',
                'sv.status',
                'ty.tahun_uji_latest'
            )
            ->select([
                't_cmp.id_varietas',
                'v.nama_varietas',
                DB::raw("COALESCE(sv.status, '-') AS status_varietas"),
                DB::raw('COALESCE(ty.tahun_uji_latest, NULL) AS tahun_uji_latest'),
                DB::raw('SUM(CASE WHEN mk.pengelompok = 1 THEN 1 ELSE 0 END) as sama_kelompok'),
                DB::raw('SUM(CASE WHEN mk.pengelompok = 1 THEN 0 ELSE 1 END) as sama_non_kelompok'),
                DB::raw('SUM(CASE WHEN mk.pengelompok = 1 THEN 2 ELSE 1 END) as skor'),
            ])
            ->orderByDesc('skor')
            ->orderByDesc('sama_kelompok')
            ->orderByDesc('sama_non_kelompok')
            ->orderBy('v.nama_varietas')
            ->limit(20)
            ->get()
            ->map(function ($r) {
                $tahun  = $r->tahun_uji_latest ? $r->tahun_uji_latest : '-';
                $status = $r->status_varietas ?: '-';
                $r->label = "{$r->nama_varietas} - {$status} - {$tahun}";
                return $r;
            });

        return response()->json(['saran' => $candidates]);
    }

    // Render tabel perbandingan
    public function tabelPerbandingan(Request $request)
{
    $request->validate([
        'id_komoditas' => 'required|integer',
        'id_varietas'  => 'required|array'
    ]);

    $id_varietas = collect($request->id_varietas)
        ->flatten()
        ->filter(fn ($v) => is_numeric($v))
        ->map(fn ($v) => (int) $v)
        ->toArray();

    // Pastikan varietas utama di urutan pertama
    $varietas_utama = (int) $request->input('varietas_utama');
    $id_varietas = array_values(array_unique(array_merge([$varietas_utama], $id_varietas)));

    // ====== Tambahan: siapkan label "nama - status - tahun" ======
    // Subquery: tahun uji terbaru untuk varietas terpilih di komoditas ini
    $subTahun = DB::table('d_transaksi as dt')
        ->select('dt.id_varietas', DB::raw('MAX(dt.tahun_uji) AS tahun_uji_latest'))
        ->where('dt.id_komoditas', $request->id_komoditas)
        ->whereIn('dt.id_varietas', $id_varietas)
        ->whereNotNull('dt.tahun_uji')
        ->groupBy('dt.id_varietas');

    // Info nama, status, tahun terbaru
    $infoRows = DB::table('m_varietas as v')
        // Cast untuk Postgres (jika beda tipe int vs varchar)
        ->leftJoin('m_status_varietas as s', function ($join) {
            $join->on(DB::raw('s.id_stat_varietas::text'), '=', DB::raw('v.id_stat_varietas'));
        })
        ->leftJoinSub($subTahun, 't', function ($join) {
            $join->on('t.id_varietas', '=', 'v.id_varietas');
        })
        ->whereIn('v.id_varietas', $id_varietas)
        ->get([
            'v.id_varietas',
            'v.nama_varietas',
            DB::raw("COALESCE(s.status, '-') as status_varietas"),
            DB::raw("COALESCE(t.tahun_uji_latest, NULL) as tahun_uji_latest"),
        ]);

    $infoById = $infoRows->keyBy('id_varietas');
    // Ambil nama varietas untuk fallback dan urutan
    $varietasCollection = MVarietas::whereIn('id_varietas', $id_varietas)->get()->keyBy('id_varietas');

    // Array untuk header tabel: id => label gabungan
    $varietasLabels = [];
    foreach ($id_varietas as $id) {
        $row    = $infoById->get($id);
        $nama   = $row->nama_varietas ?? ($varietasCollection[$id]->nama_varietas ?? '-');
        $status = $row->status_varietas ?? '-';
        $tahun  = $row->tahun_uji_latest ?: '-';
        $varietasLabels[$id] = "{$nama} - {$status} - {$tahun}";
    }

    // ====== Data karakteristik & hasil ======
    $karakteristik = MKarakteristik::where('id_komoditas', $request->id_komoditas)
        ->orderBy('id_karakteristik')
        ->get()
        ->groupBy('jenis_karakteristik');

    $data = DTransaksi::where('id_komoditas', $request->id_komoditas)
        ->whereIn('id_varietas', $id_varietas)
        ->get();

    // Tetap sediakan $varietas (id => nama) jika dipakai tempat lain
    $varietas = collect($id_varietas)->mapWithKeys(function ($id) use ($varietasCollection) {
        return [$id => $varietasCollection[$id]->nama_varietas ?? '-'];
    });

    $result = [];
    $foto   = [];
    foreach ($karakteristik as $jenis => $listKar) {
        foreach ($listKar as $kar) {
            foreach ($id_varietas as $vid) {
                $val = $data->first(fn ($d) =>
                    $d->id_karakteristik == $kar->id_karakteristik && $d->id_varietas == $vid
                );
                $result[$kar->id_karakteristik][$vid] = $val->ekspresi ?? '-';
                $foto[$kar->id_karakteristik][$vid]   = ($val && $val->foto) ? \Storage::url($val->foto) : null;
            }
        }
    }

    return view('dashboard._tabel_perbandingan', [
        'karakteristik'       => $karakteristik,
        'varietas'            => $varietas,        // id => nama (lama)
        'varietasLabels'      => $varietasLabels,  // id => "nama - status - tahun" (baru)
        'result'              => $result,
        'foto'                => $foto,
        'varietas_utama'      => $varietas_utama,
        'nama_varietas_utama' => $varietasLabels[$varietas_utama] ?? ($varietas[$varietas_utama] ?? '-'),
    ]);
}


    // AJAX: List varietas pada komoditas tertentu (untuk dropdown) -> dengan label lengkap
    public function getVarietasByKomoditas(Request $request)
    {
        $request->validate([
            'id_komoditas' => 'required|integer',
        ]);

        // Tahun uji terbaru per varietas (dibatasi komoditas)
        $subTahun = DB::table('d_transaksi as dt')
            ->select('dt.id_varietas', DB::raw('MAX(dt.tahun_uji) AS tahun_uji_latest'))
            ->where('dt.id_komoditas', $request->id_komoditas)
            ->whereNotNull('dt.tahun_uji')
            ->groupBy('dt.id_varietas');

        $rows = DB::table('m_varietas as v')
            // CAST untuk Postgres: integer -> text
            ->leftJoin('m_status_varietas as s', function ($join) {
                $join->on(DB::raw('s.id_stat_varietas::text'), '=', DB::raw('v.id_stat_varietas'));
            })
            ->leftJoinSub($subTahun, 't', function ($join) {
                $join->on('t.id_varietas', '=', 'v.id_varietas');
            })
            ->where('v.id_komoditas', $request->id_komoditas)
            ->orderBy('v.nama_varietas')
            ->get([
                'v.id_varietas',
                'v.nama_varietas',
                DB::raw("COALESCE(s.status, '-') as status_varietas"),
                DB::raw("COALESCE(t.tahun_uji_latest, NULL) as tahun_uji_latest"),
            ]);

        $out = $rows->map(function ($r) {
            $tahun  = $r->tahun_uji_latest ? $r->tahun_uji_latest : '-';
            $status = $r->status_varietas ?: '-';
            return [
                'id_varietas'      => (int) $r->id_varietas,
                'nama_varietas'    => $r->nama_varietas,
                'status_varietas'  => $status,
                'tahun_uji_latest' => $r->tahun_uji_latest,
                'label'            => "{$r->nama_varietas} - {$status} - {$tahun}",
            ];
        });

        return response()->json($out);
    }
}
