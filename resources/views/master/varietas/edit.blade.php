@extends('layouts.app')
@section('title', 'Master Varietas - Edit')
@section('content')
<h3 class="mb-4" style="color:#39882f">
  <span style="font-size:1.2em;">🌱</span>
  Master Varietas – Edit Grid
</h3>

<div id="ajaxAlert" aria-live="polite"></div>

<form id="formGrid" enctype="multipart/form-data" autocomplete="off"
      action="{{ route('master.varietas.update', $id_varietas) }}" method="POST">
  @csrf
  @method('PUT')

  <input type="hidden" name="id_komoditas" value="{{ $id_komoditas }}">
  <input type="hidden" name="id_stat_varietas" value="{{ $id_stat_varietas }}">
  <input type="hidden" name="pemilik_varietas" value="{{ $pemilik_varietas ?? '' }}">

  <div class="mb-3 row align-items-center">
    <label class="col-sm-2 col-form-label fw-semibold" style="color:#3d6631">Nama Varietas</label>
    <div class="col-sm-4">
      <input type="text" name="nama_varietas" class="form-control form-control-sm border-success"
             value="{{ $nama_varietas }}" required>
    </div>
  </div>

  <div class="mb-3 row align-items-center">
    <label class="col-sm-2 col-form-label fw-semibold" style="color:#3d6631" for="tgl_input">Tanggal Input</label>
    <div class="col-sm-3">
      <input type="date" id="tgl_input" name="tgl_input" value="{{ $tgl_input }}" class="form-control form-control-sm border-success" required>
    </div>
  </div>

  @php
    $PVT_ID = $PVT_ID ?? -1;
    $isPvt  = ((int)$id_stat_varietas === (int)$PVT_ID);
  @endphp

  @if($isPvt)
  <div class="mb-3 row align-items-center">
    <label class="col-sm-2 col-form-label fw-semibold" style="color:#3d6631" for="no_sertifikat">Nomor Sertifikat (PVT)</label>
    <div class="col-sm-4">
      <input type="text" id="no_sertifikat" name="no_sertifikat" class="form-control form-control-sm border-success"
             value="" placeholder="Contoh: 123/ABC/2025">
      <div class="form-text">Gunakan format resmi PVT.</div>
    </div>
  </div>
  @else
    <input type="hidden" name="no_sertifikat" value="">
  @endif

  <div class="table-responsive">
    <table class="table table-bordered align-middle" id="karakteristik-table">
      <thead class="table-success align-middle">
        <tr>
          <th style="width:16%">Karakteristik</th>
          <th style="width:16%">Ekspresi</th>
          <th style="width:16%">Note</th>
          <th style="width:16%">Keterangan</th>
          <th style="width:16%">Varietas Contoh</th>
          <th style="width:10%">Foto</th>
          <th style="width:10%">Preview</th>
        </tr>
      </thead>
      <tbody>
      @foreach($karakteristik as $jenis => $listKarakteristik)
        <tr class="table-group">
          <td colspan="7"><span class="group-icon">🪴</span><span class="fw-semibold">{{ $jenis }}</span></td>
        </tr>
        @foreach($listKarakteristik as $c)
          @php $old = $existing[$c->id_karakteristik] ?? null; @endphp
          <tr>
            <td>
              <span class="karak-nama">{{ $c->nama_karakteristik }}</span>
              @if((int)($c->pengelompok ?? 0) === 1)
                <span class="badge bg-light text-success border ms-1" style="font-weight:600;">Pengelompokan</span>
              @endif
              <input type="hidden" name="data[{{$c->id_karakteristik}}][id_karakteristik]" value="{{ $c->id_karakteristik }}">
            </td>

            {{-- EKSPRESI --}}
            <td>
              <div class="input-group input-group-sm">
                <select class="form-select ekspresi-dropdown"
                        data-input="ekspresiInput{{$c->id_karakteristik}}"
                        data-note-input="noteInput{{$c->id_karakteristik}}"
                        data-varietas-input="varietasContoh{{$c->id_karakteristik}}">
                  <option value="">Pilih ekspresi</option>
                  @foreach($c->ekspresi_list as $e)
                    <option value="{{ $e->ekspresi }}"
                            data-note="{{ $e->no_note }}"
                            data-varietas="{{ $e->varietas_contoh }}"
                            {{ ($old && $old['ekspresi']===$e->ekspresi)?'selected':'' }}>
                      {{ $e->ekspresi }}
                    </option>
                  @endforeach
                  <option value="__other__" {{ ($old && $old['ekspresi'] && !$c->ekspresi_list->pluck('ekspresi')->contains($old['ekspresi']))?'selected':'' }}>Lainnya…</option>
                </select>
                <input type="text" class="form-control ms-1 ekspresi-input"
                       name="data[{{$c->id_karakteristik}}][ekspresi]"
                       id="ekspresiInput{{$c->id_karakteristik}}"
                       value="{{ $old['ekspresi'] ?? '' }}"
                       placeholder="Ekspresi lain"
                       autocomplete="off"
                       {{ ($old && $old['ekspresi'] && !$c->ekspresi_list->pluck('ekspresi')->contains($old['ekspresi']))?'':'readonly' }}>
              </div>
            </td>

            {{-- NOTE (bebas edit karena perbandingan berbasis NOTE) --}}
            <td>
              <input type="text" class="form-control form-control-sm note-input"
                     name="data[{{$c->id_karakteristik}}][note]"
                     id="noteInput{{$c->id_karakteristik}}"
                     value="{{ $old['note'] ?? '' }}"
                     placeholder="Note (otomatis/manual)">
            </td>

            {{-- KETERANGAN --}}
            <td>
              <input type="text" class="form-control form-control-sm keterangan-input"
                     name="data[{{$c->id_karakteristik}}][keterangan]"
                     id="ketInput{{$c->id_karakteristik}}"
                     value="{{ $old['keterangan'] ?? '' }}"
                     placeholder="Keterangan tambahan">
            </td>

            {{-- VARIETAS CONTOH --}}
            <td>
              <input type="text" class="form-control form-control-sm border-success varietas-contoh-input"
                     id="varietasContoh{{$c->id_karakteristik}}"
                     name="data[{{$c->id_karakteristik}}][varietas_contoh]"
                     value="{{ $old['varietas_contoh'] ?? '' }}"
                     placeholder="Varietas Contoh (otomatis)">
            </td>

            {{-- FOTO --}}
            <td>
              <input type="hidden" name="data[{{$c->id_karakteristik}}][foto_existing]" value="{{ $old['foto_path'] ?? '' }}">
              <div class="d-flex gap-2 align-items-center">
                <input type="file" class="form-control file-input form-control-sm border-success"
                       name="data[{{$c->id_karakteristik}}][foto]"
                       accept="image/*"
                       data-preview="preview{{$c->id_karakteristik}}"
                       data-karakteristik="{{ $c->nama_karakteristik }}"
                       data-clear-btn="clearBtn{{$c->id_karakteristik}}">
                <button type="button" class="btn btn-outline-secondary btn-sm {{ empty($old['foto_url'])?'d-none':'' }}"
                        id="clearBtn{{$c->id_karakteristik}}">Hapus</button>
              </div>
              <small class="text-muted">Maks 3 MB. JPG/PNG/WebP.</small>

              <div class="form-check mt-1">
                <input class="form-check-input" type="checkbox"
                       name="data[{{$c->id_karakteristik}}][hapus_foto]"
                       id="hapusFoto{{$c->id_karakteristik}}">
                <label class="form-check-label" for="hapusFoto{{$c->id_karakteristik}}">
                  Hapus foto lama
                </label>
              </div>
            </td>

          {{-- PREVIEW --}}
          @php
            $fotoPath = $old['foto_path'] ?? null; // contoh nilai di DB: "foto/ACwiN....png"
            $fotoUrl  = $fotoPath ? asset('storage/'.$fotoPath) : '';
          @endphp
          <td class="text-center">
            <img id="preview{{$c->id_karakteristik}}"
                src="{{ $fotoUrl }}"
                alt="Preview"
                class="img-preview"
                style="{{ $fotoPath ? '' : 'display:none;' }}"
                data-karakteristik="{{ $c->nama_karakteristik }}">
          </td>

          </tr>
        @endforeach
      @endforeach
      </tbody>
    </table>
  </div>

  <div class="mt-4 d-flex justify-content-end gap-2">
    <button type="submit" class="btn btn-success px-5 py-2 fs-6 shadow-sm" id="btnSubmit" style="border-radius:9px;">
      💾 Simpan Perubahan
    </button>
  </div>
</form>

{{-- Styles + Scripts: pakai blok yang sama seperti versi kamu --}}
{{-- Tambahkan JS berikut agar checkbox "hapus foto" menyembunyikan preview --}}
<script>
document.addEventListener('change', function(e){
  if(e.target && e.target.id && e.target.id.startsWith('hapusFoto')){
    const id = e.target.id.replace('hapusFoto','');
    const file = document.querySelector('input[name="data['+id+'][foto]"]');
    const prev = document.getElementById('preview'+id);
    const clr  = document.getElementById('clearBtn'+id);
    if(e.target.checked){
      if(file) file.value = '';
      if(prev){ prev.src=''; prev.style.display='none'; }
      if(clr){ clr.classList.add('d-none'); }
    }
  }
});
</script>
@endsection
