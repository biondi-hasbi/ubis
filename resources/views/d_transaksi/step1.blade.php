@extends('layouts.app')
@section('title', 'Input Data - Step 1')
@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height:70vh;">
  <form method="POST" action="{{ route('input_transaksi.step2') }}" id="formStep1"
        class="shadow-sm"
        style="
          background: #f4fbf3;
          border-radius: 18px;
          padding: 32px 22px 26px 22px;
          min-width: 270px;
          max-width: 400px;
          width: 100%;
        ">
      @csrf

      <h3 class="mb-4 text-center" style="color:#39882f">
          <span style="font-size:1.1em;">🌱</span>
          Input Transaksi – Pilih Komoditas & Varietas
      </h3>

      {{-- Global error --}}
      @if ($errors->any())
        <div class="alert alert-danger py-2">
          <div class="small mb-1">Periksa kembali isian berikut:</div>
          <ul class="mb-0 ps-3">
            @foreach ($errors->all() as $error)
              <li class="small">{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      {{-- Komoditas --}}
      <div class="mb-3">
          <label class="form-label fw-semibold" style="color:#3d6631">🌾 Komoditas</label>
          <select name="id_komoditas" class="form-control form-control-sm border-success select2-komoditas" required>
              <option></option>
              @foreach($komoditas as $k)
                  <option value="{{ $k->id_komoditas }}" {{ old('id_komoditas') == $k->id_komoditas ? 'selected' : '' }}>
                      {{ $k->nama_komoditas }}
                  </option>
              @endforeach
          </select>
          @error('id_komoditas') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      {{-- Nama Varietas --}}
      <div class="mb-3">
          <label class="form-label fw-semibold" style="color:#3d6631">🌼 Nama Varietas (baru)</label>
          <input type="text" name="nama_varietas" class="form-control form-control-sm border-success"
                 placeholder="Contoh: Pandan Wangi" value="{{ old('nama_varietas') }}" required>
          @error('nama_varietas') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      {{-- Pemilik Varietas --}}
      <div class="mb-3">
          <label class="form-label fw-semibold" style="color:#3d6631">👤 Pemilik Varietas</label>
          <input type="text" name="pemilik_varietas" class="form-control form-control-sm border-success"
                 placeholder="Nama pemilik/pengusul varietas (opsional)" value="{{ old('pemilik_varietas') }}">
          @error('pemilik_varietas') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      {{-- Tahun Uji --}}
      <div class="mb-3">
          <label class="form-label fw-semibold" style="color:#3d6631">📅 Tahun Uji</label>
          <input type="number" name="tahun_uji" id="tahun_uji"
                 class="form-control form-control-sm border-success"
                 placeholder="contoh: {{ date('Y') }}"
                 value="{{ old('tahun_uji', date('Y')) }}"
                 min="1900" max="{{ date('Y') }}" required>
          @error('tahun_uji') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      {{-- Status Varietas --}}
      <div class="mb-3">
          <label class="form-label fw-semibold" style="color:#3d6631">🪴 Status Varietas</label>
          <select name="id_stat_varietas" id="id_stat_varietas" class="form-control form-control-sm border-success" required>
              <option value="">Pilih Status</option>
              @foreach($statusList as $s)
                  @php
                      $statusName = strtolower(trim($s->status ?? $s->nama ?? $s->nama_status ?? ''));
                  @endphp
                  <option value="{{ $s->id_stat_varietas }}"
                          data-status-name="{{ $statusName }}"
                          {{ old('id_stat_varietas') == $s->id_stat_varietas ? 'selected' : '' }}>
                      {{ $s->status ?? $s->nama ?? $s->nama_status }}
                  </option>
              @endforeach
          </select>
          @error('id_stat_varietas') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      {{-- Nomor Sertifikat -> hanya tampil & required jika status = PVT --}}
      <div class="mb-3" id="noSertGroup" style="display:none;">
          <label class="form-label fw-semibold" style="color:#3d6631">🆔 Nomor Sertifikat</label>
          <input type="text"
                 name="no_sertifikat"
                 id="no_sertifikat"
                 class="form-control form-control-sm border-success"
                 placeholder="Nomor sertifikat varietas (wajib untuk PVT)"
                 value="{{ old('no_sertifikat') }}">
          @error('no_sertifikat') <small class="text-danger">{{ $message }}</small> @enderror
      </div>

      <div class="d-flex justify-content-end mt-4">
          <button type="submit" class="btn btn-success px-4 py-2 shadow-sm" style="border-radius: 9px; font-size:1em;">
              Lanjut <span style="font-size:1.1em;">🌿</span>
          </button>
      </div>
  </form>
</div>

<!-- jQuery WAJIB sebelum Select2 -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Select2 CSS/JS CDN -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<style>
#formStep1 input:focus, #formStep1 select:focus {
    box-shadow: 0 0 0 2px #98e6ad3c;
    border-color: #54c86b;
}
@media (max-width: 600px) {
    #formStep1 {
        padding: 24px 9px 20px 9px;
        min-width: unset;
        max-width: 97vw;
    }
}
.select2-container--default .select2-selection--single {
    border-color: #76d17d !important;
    height: 32px;
    padding: 2px 6px;
    border-radius: 6px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    color: #246f32;
    font-size: 1em;
    line-height: 28px;
}
.select2-container .select2-selection--single:focus {
    border-color: #54c86b !important;
    outline: none;
}
</style>

<script>
$(document).ready(function() {
  // select2 untuk komoditas
  $('.select2-komoditas').select2({
    placeholder: "Ketik komoditas, misal: Kentang",
    allowClear: true,
    width: '100%',
    dropdownParent: $('#formStep1')
  });

  // ===== Toggle No Sertifikat berdasar status =====
  const $status = $('#id_stat_varietas');
  const $group  = $('#noSertGroup');
  const $input  = $('#no_sertifikat');

  // Cari value (ID) untuk opsi yang teksnya tepat "PVT"
  const PVT_VALUE = (function(){
    let pv = null;
    $status.find('option').each(function(){
      const txt = ($(this).text() || '').trim().toLowerCase();
      if (txt === 'pvt') { pv = $(this).val(); return false; }
    });
    return pv;
  })();

  function isSelectedPVT() {
    const val = ($status.val() || '').toString();
    const selectedText = ($status.find('option:selected').text() || '').toLowerCase();
    if (PVT_VALUE !== null) {
      return val === PVT_VALUE;
    }
    return selectedText.includes('pvt');
  }

  function toggleNoSert() {
    if (isSelectedPVT()) {
      $group.show();
      $input.attr('required', 'required');
    } else {
      $group.hide();
      $input.removeAttr('required').val('');
    }
  }

  // Jalan saat load & saat berubah
  toggleNoSert();
  $status.on('change', toggleNoSert);

  // Clamp Tahun Uji ke rentang 1900..tahun berjalan saat blur
  const currentYear = new Date().getFullYear();
  $('#tahun_uji').on('blur', function() {
    let v = parseInt($(this).val(), 10);
    if (isNaN(v)) return;
    if (v < 1900) v = 1900;
    if (v > currentYear) v = currentYear;
    $(this).val(v);
  });
});
</script>
@endsection
