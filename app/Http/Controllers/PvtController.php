<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PvtController extends Controller
{
    public function index(Request $request)
    {
        $query = "
            WITH pembayaran_cte AS (
                SELECT
                    p.no_sertifikat AS sertifikat_penerima,
                    p.pemegang_hak_pvt,
                    p.jenis_tanaman,
                    p.nama_varietas,
                    p.tanggal_pengesahan,
                    p.status,
                    ct.*,

                    (
                        SELECT COUNT(*)
                        FROM unnest(ARRAY[
                            \"1\", \"2\", \"3\", \"4\", \"5\", \"6\", \"7\", \"8\", \"9\", \"10\",
                            \"11\", \"12\", \"13\", \"14\", \"15\", \"16\", \"17\", \"18\", \"19\", \"20\",
                            \"21\", \"22\", \"23\", \"24\", \"25\", \"26\", \"27\", \"28\", \"29\", \"30\", \"31\" 
                        ]) AS val
                        WHERE val IS NOT NULL
                    ) AS total_tahun_dibayar,

                    (EXTRACT(YEAR FROM AGE(CURRENT_DATE, p.tanggal_pengesahan)) + 1) AS total_seharusnya_bayar,

                    (
                        (EXTRACT(YEAR FROM AGE(CURRENT_DATE, p.tanggal_pengesahan)) + 1) -
                        (
                            SELECT COUNT(*)
                            FROM unnest(ARRAY[
                                \"1\", \"2\", \"3\", \"4\", \"5\", \"6\", \"7\", \"8\", \"9\", \"10\",
                                \"11\", \"12\", \"13\", \"14\", \"15\", \"16\", \"17\", \"18\", \"19\", \"20\",
                                \"21\", \"22\", \"23\", \"24\", \"25\", \"26\", \"27\", \"28\", \"29\", \"30\", \"31\" 
                            ]) AS val
                            WHERE val IS NOT NULL
                        )
                    ) AS kurang_bayar

                FROM (
                    SELECT *
                    FROM crosstab(
                        $$
                            SELECT no_sertifikat, pembayaran_ke, tgl_bayar::TEXT
                            FROM pembayaran_pvt_2
                            ORDER BY 1, 2
                        $$,
                        $$ SELECT generate_series(1, 31) $$
                    ) AS ct (
                        no_sertifikat TEXT,
                        \"1\" TEXT, \"2\" TEXT, \"3\" TEXT, \"4\" TEXT, \"5\" TEXT,
                        \"6\" TEXT, \"7\" TEXT, \"8\" TEXT, \"9\" TEXT, \"10\" TEXT,
                        \"11\" TEXT, \"12\" TEXT, \"13\" TEXT, \"14\" TEXT, \"15\" TEXT,
                        \"16\" TEXT, \"17\" TEXT, \"18\" TEXT, \"19\" TEXT, \"20\" TEXT,
                        \"21\" TEXT, \"22\" TEXT, \"23\" TEXT, \"24\" TEXT, \"25\" TEXT,
                        \"26\" TEXT, \"27\" TEXT, \"28\" TEXT, \"29\" TEXT, \"30\" TEXT, \"31\" TEXT
                    )
                ) AS ct
                RIGHT JOIN penerima_pvt p ON ct.no_sertifikat = p.no_sertifikat
            )

            SELECT *
            FROM pembayaran_cte
            ORDER BY sertifikat_penerima ASC
        ";

    $data = collect(DB::select($query));

    return view('pvt.index', compact('data'));
    }
}