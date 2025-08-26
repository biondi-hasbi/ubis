@php
    // Fallback kalau controller belum mengirim $varietas_utama
    if (!isset($varietas_utama) && !empty($varietas)) {
        $varietas_utama = array_key_first($varietas);
    }

    // Siapkan counter per pembanding
    $sameCountGrouped = [];
    $sameCountUngrouped = [];
    foreach($varietas as $vid => $nama){
        if ($vid == $varietas_utama) {
            $sameCountGrouped[$vid]   = null;
            $sameCountUngrouped[$vid] = null;
        } else {
            $sameCountGrouped[$vid]   = 0;
            $sameCountUngrouped[$vid] = 0;
        }
    }

    // Hitung jumlah sama (berdasarkan pengelompok)
    foreach($karakteristik as $jenis => $listKar){
        foreach($listKar as $kar){
            $mainValRaw = $result[$kar->id_karakteristik][$varietas_utama] ?? null;
            $mainVal    = is_string($mainValRaw) ? strtolower(trim($mainValRaw)) : $mainValRaw;

            foreach($varietas as $vid => $nama){
                if ($vid == $varietas_utama) continue;

                $valRaw = $result[$kar->id_karakteristik][$vid] ?? null;
                $valCmp = is_string($valRaw) ? strtolower(trim($valRaw)) : $valRaw;

                $match = ($mainVal !== null && $mainVal !== '-' && $valCmp === $mainVal);
                if ($match){
                    if ((int)($kar->pengelompok ?? 0) === 1) {
                        $sameCountGrouped[$vid]++;
                    } else {
                        $sameCountUngrouped[$vid]++;
                    }
                }
            }
        }
    }

    // Susun ulang isi tabel: pengelompok dulu (tetap pertahankan urutan asli)
    $ordered = [];
    foreach ($karakteristik as $jenis => $listKar) {
        foreach ($listKar as $kar) {
            if ((int)($kar->pengelompok ?? 0) === 1) {
                $ordered[] = ['jenis' => $jenis, 'data' => $kar];
            }
        }
        foreach ($listKar as $kar) {
            if ((int)($kar->pengelompok ?? 0) !== 1) {
                $ordered[] = ['jenis' => $jenis, 'data' => $kar];
            }
        }
    }
    $currentJenis = null;
@endphp

<table class="table table-bordered align-middle" style="background:#fcfdfa;">
    <thead class="table-success align-middle">
    <tr>
        <th style="width:24%;">Karakteristik</th>
        @php $j = 1; @endphp
        @foreach($varietas as $idv => $namav)
    @php $labelGabungan = $varietasLabels[$idv] ?? $namav; @endphp
    <th class="text-center">
        @if($idv == $varietas_utama)
            🌿 Varietas Utama<br><small class="text-muted">({{ $labelGabungan }})</small>
        @else
            🔁 Pembanding {{ $j++ }}<br><small class="text-muted">({{ $labelGabungan }})</small>
        @endif
    </th>
@endforeach

    </tr>
    <tr>
        <th class="text-end" style="background:#eefbea;">Jumlah Sama (Pengelompokan)</th>
        @foreach($varietas as $vid => $nama)
            <th class="text-center" style="background:#eefbea;">
                @if($vid == $varietas_utama)
                    –
                @else
                    <span class="badge bg-success">{{ $sameCountGrouped[$vid] }}</span>
                @endif
            </th>
        @endforeach
    </tr>
    <tr>
        <th class="text-end" style="background:#f3fff5;">Jumlah Sama (Di luar Pengelompokan)</th>
        @foreach($varietas as $vid => $nama)
            <th class="text-center" style="background:#f3fff5;">
                @if($vid == $varietas_utama)
                    –
                @else
                    <span class="badge bg-primary">{{ $sameCountUngrouped[$vid] }}</span>
                @endif
            </th>
        @endforeach
    </tr>
    </thead>

<tbody>
@php
    // Gabungkan semua karakteristik jadi 1 array
    $allKar = [];
    foreach($karakteristik as $jenis => $listKar){
        foreach($listKar as $kar){
            $allKar[] = [
                'jenis' => $jenis,
                'data'  => $kar
            ];
        }
    }

    // Urutkan: pengelompok == 1 di atas, sisanya di bawah
    usort($allKar, function($a, $b){
        return ($b['data']->pengelompok <=> $a['data']->pengelompok);
    });

    $currentJenis = null;
@endphp

@foreach($allKar as $item)
    @php
        $kar = $item['data'];
        $jenis = $item['jenis'];

        // Kalau jenis berubah, cetak header kelompok
        if ($currentJenis !== $jenis) {
            $currentJenis = $jenis;
    @endphp
        <tr style="background: #e8f9ee;">
            <td colspan="{{ 1 + count($varietas) }}">
                <strong><span style="color:#22955f;">🪴 {{ $jenis }}</span></strong>
            </td>
        </tr>
    @php
        }

        $mainValRaw = $result[$kar->id_karakteristik][$varietas_utama] ?? null;
        $mainVal    = is_string($mainValRaw) ? strtolower(trim($mainValRaw)) : $mainValRaw;
    @endphp

    <tr>
        <td style="font-weight:500;color:#166d39;">
            {{ $kar->nama_karakteristik }}
            @if((int)($kar->pengelompok ?? 0) === 1)
                <span class="badge bg-light text-success border ms-1" style="font-weight:600;">Pengelompokan</span>
            @endif
        </td>

        @foreach($varietas as $vid => $nama)
            @php
                $valRaw = $result[$kar->id_karakteristik][$vid] ?? '-';
                $valCmp = is_string($valRaw) ? strtolower(trim($valRaw)) : $valRaw;
                $isSameAsMain = ($vid != $varietas_utama)
                                && ($mainVal !== null && $mainVal !== '-')
                                && ($valCmp === $mainVal);
            @endphp
            <td class="text-center {{ $isSameAsMain ? 'match-main' : '' }}">
                <div style="font-weight:500;">
                    @if($isSameAsMain) <span class="icon-same">✅</span> @endif
                    {{ $valRaw ?? '-' }}
                    @if($isSameAsMain) <span class="badge bg-match align-middle ms-2">Sama</span> @endif
                </div>

                @if(!empty($foto[$kar->id_karakteristik][$vid]))
                    <img src="{{ url($foto[$kar->id_karakteristik][$vid]) }}"
                         alt="Foto"
                         style="max-width:140px;max-height:140px;border-radius:12px;box-shadow:0 1px 6px #ccc;">
                @endif
            </td>
        @endforeach
    </tr>
@endforeach
</tbody>


</table>

<style>
.match-main{
    background: #f1ffe9 !important;
    box-shadow: inset 0 0 0 2px #a5e08f;
}
.badge.bg-match{
    background:#56c271 !important;
    font-weight:600;
    font-size:0.75em;
}
.icon-same{
    color:#28a745;
    font-size:1em;
    margin-right:3px;
}
</style>
