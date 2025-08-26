<?php

namespace App\Http\Controllers;

use App\Models\MKomoditas;
use App\Models\MVarietas;
use App\Models\MKarakteristik;
use App\Models\DTransaksi;
use App\Models\MStatusVarietas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema; // ✅ untuk cek kolom created_at/updated_at
use Illuminate\Validation\ValidationException;

class DTransaksiController extends Controller
{
    // STEP 1: Pilih komoditas dan input nama & status varietas
    public function formStep1()
    {
        $komoditas   = MKomoditas::orderBy('nama_komoditas')->get();
        $statusList  = MStatusVarietas::orderBy('status')->get(['id_stat_varietas', 'status']);
        return view('d_transaksi.step1', compact('komoditas', 'statusList'));
    }

    // STEP 2: Tampilkan grid karakteristik (dengan kondisi PVT)
    public function formStep2(Request $request)
    {
        $request->validate([
            'id_komoditas'    => 'required|integer',
            'nama_varietas'   => 'required|string',
            'id_stat_varietas'=> 'required|exists:m_status_varietas,id_stat_varietas',
            'no_sertifikat'   => 'nullable|string|max:255',
            'pemilik_varietas'=> 'nullable|string|max:255',
            // ✅ Validasi tahun uji sebagai tahun 4 digit yang masuk akal
            'tahun_uji'       => 'required|digits:4|integer|min:1900|max:' . date('Y'),
        ]);

        if (!MKomoditas::where('id_komoditas', $request->id_komoditas)->exists()) {
            throw ValidationException::withMessages(['id_komoditas' => 'Komoditas tidak ditemukan']);
        }

        // Ambil ID PVT dari m_status_varietas (kolom "status", dibandingkan case-insensitive)
        $PVT_ID = DB::table('m_status_varietas')
            ->whereRaw('LOWER(status) = ?', ['pvt'])
            ->value('id_stat_varietas');

        // Karakteristik (urut by id, lalu jenis)
       $karakteristik_raw = MKarakteristik::where('id_komoditas', $request->id_komoditas)
        ->with(['ekspresi' => function ($q) {
        $q->select('id_note','id_karakteristik','ekspresi','no_note','varietas_contoh')
          ->orderBy('no_note')
          ->orderBy('id_note');
            }])
            ->orderBy('id_karakteristik')
            ->orderBy('jenis_karakteristik')
            ->get();


        $karakteristik = $karakteristik_raw->groupBy('jenis_karakteristik');

        return view('d_transaksi.step2', [
            'id_komoditas'     => $request->id_komoditas,
            'nama_varietas'    => $request->nama_varietas,
            'id_stat_varietas' => $request->id_stat_varietas,
            'no_sertifikat'    => $request->no_sertifikat,
            'pemilik_varietas' => $request->pemilik_varietas,
            'karakteristik'    => $karakteristik,
            'tgl_input'        => date('Y-m-d'),
            'PVT_ID'           => $PVT_ID,
            'tahun_uji'        => $request->tahun_uji, // ✅ diteruskan ke view
        ]);
    }

    // STEP 3: Simpan data grid ke d_transaksi dan upsert varietas
    public function storeGrid(Request $request)
    {
        $rules = [
            'id_komoditas'      => 'required|integer',
            'nama_varietas'     => 'required|string',
            'id_stat_varietas'  => 'required|exists:m_status_varietas,id_stat_varietas',
            'no_sertifikat'     => 'nullable|string|max:255',
            'pemilik_varietas'  => 'nullable|string|max:255',
            'tgl_input'         => 'required|date',
            // ✅ Validasi utama tahun uji (4 digit dan masuk akal)
            'tahun_uji'         => 'required|digits:4|integer|min:1900|max:' . date('Y'),
            'data'              => 'required|array',
            'data.*.ekspresi'   => 'nullable|string',
            'data.*.note'       => 'nullable|string',
            'data.*.keterangan' => 'nullable|string|max:1000',
            'data.*.varietas_contoh' => 'nullable|string|max:255',
            'data.*.foto'       => 'nullable|file|image|mimes:jpg,jpeg,png,webp|max:3072',
        ];

        $validated = $request->validate($rules);

        DB::beginTransaction();
        try {
            // Upsert varietas
            $varietas = MVarietas::updateOrCreate(
                [
                    'nama_varietas' => $validated['nama_varietas'],
                    'id_komoditas'  => $validated['id_komoditas'],
                ],
                [
                    'id_stat_varietas'  => $validated['id_stat_varietas'],
                    'no_sertifikat'     => $validated['no_sertifikat'] ?? null,
                    'pemilik_varietas'  => $validated['pemilik_varietas'] ?? null,
                ]
            );

            // Daftar karakteristik valid untuk komoditas ini
            $validKarIds = MKarakteristik::where('id_komoditas', $validated['id_komoditas'])
                ->pluck('id_karakteristik')
                ->map(fn($v) => (string)$v)
                ->toArray();

            // Cek apakah tabel punya kolom created_at/updated_at (agar tidak error jika tidak ada)
            $hasCreatedAt = Schema::hasColumn('d_transaksi', 'created_at');
            $hasUpdatedAt = Schema::hasColumn('d_transaksi', 'updated_at');

            $insertRows = [];
            foreach ($validated['data'] as $karakteristik_id => $row) {
                if (!in_array((string)$karakteristik_id, $validKarIds, true)) {
                    continue;
                }

                $fotoPath = null;
                if (isset($row['foto']) && $row['foto'] instanceof \Illuminate\Http\UploadedFile) {
                    $fotoPath = $row['foto']->store('foto', 'public'); // simpan ke storage/app/public/foto
                }

                $rowData = [
                    'id_varietas'      => $varietas->id_varietas,
                    'id_komoditas'     => $validated['id_komoditas'],
                    'id_karakteristik' => (int)$karakteristik_id,
                    'ekspresi'         => $row['ekspresi'] ?? null,
                    'note'             => $row['note'] ?? null,
                    'keterangan'       => $row['keterangan'] ?? null,
                    'varietas_contoh'  => $row['varietas_contoh'] ?? null,
                    'tgl_input'        => $validated['tgl_input'],
                    'foto'             => $fotoPath,
                    'tahun_uji'        => (int)$validated['tahun_uji'], // ✅ simpan tahun_uji per baris
                ];

                if ($hasCreatedAt) $rowData['created_at'] = now();
                if ($hasUpdatedAt) $rowData['updated_at'] = now();

                $insertRows[] = $rowData;
            }

            // Hapus data lama untuk varietas + komoditas ini agar replace total (sesuai pola kamu)
            DB::table('d_transaksi')
                ->where('id_varietas', $varietas->id_varietas)
                ->where('id_komoditas', $validated['id_komoditas'])
                ->delete();

            // Insert baru jika ada
            if (!empty($insertRows)) {
                DB::table('d_transaksi')->insert($insertRows);
            }

            DB::commit();

            if ($request->ajax()) {
                return response()->json([
                    'success'  => true,
                    'message'  => 'Semua data berhasil disimpan!',
                    'redirect' => route('perbandingan.index'),
                ]);
            }

            return redirect()->route('perbandingan.index')->with('success', 'Semua data berhasil disimpan!');
        } catch (\Throwable $e) {
            DB::rollBack();
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menyimpan data: ' . $e->getMessage(),
                ], 500);
            }
            return back()->withErrors(['general' => $e->getMessage()])->withInput();
        }
    }
}
