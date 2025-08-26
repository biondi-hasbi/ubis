@extends('layouts.app')
@section('title','Edit Karakteristik')

@section('content')
<div class="container py-4" style="max-width:920px;">
  <h4 class="mb-3 text-primary">✏️ Edit Karakteristik</h4>

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('master.karakteristik.update', $kar->id_karakteristik) }}">
    @csrf
    @method('PUT')

    <div class="row g-3">
      <div class="col-md-6">
        <label class="form-label">Komoditas <span class="text-danger">*</span></label>
        <select name="id_komoditas" class="form-select" required>
          <option value="">-- Pilih Komoditas --</option>
          @foreach($komoditas as $k)
            <option value="{{ $k->id_komoditas }}"
              {{ (string)old('id_komoditas', $kar->id_komoditas) === (string)$k->id_komoditas ? 'selected' : '' }}>
              {{ $k->nama_komoditas }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="col-md-6">
        <label class="form-label">Nama Karakteristik <span class="text-danger">*</span></label>
        <input type="text" name="nama_karakteristik" class="form-control" required
               value="{{ old('nama_karakteristik', $kar->nama_karakteristik) }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">Jenis Karakteristik</label>
        <input type="text" name="jenis_karakteristik" class="form-control"
               value="{{ old('jenis_karakteristik', $kar->jenis_karakteristik) }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">Kode Pengamatan</label>
        <input type="text" name="kode_pengamatan" class="form-control"
               value="{{ old('kode_pengamatan', $kar->kode_pengamatan) }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">Stage</label>
        <input type="text" name="stage" class="form-control"
               value="{{ old('stage', $kar->stage) }}">
      </div>

      <div class="col-md-6">
        <label class="form-label">English Name</label>
        <input type="text" name="eng_nama_karateristik" class="form-control"
               value="{{ old('eng_nama_karateristik', $kar->eng_nama_karateristik) }}">
      </div>

      {{-- NOMOR PPU (baru) --}}
      <div class="col-md-6">
        <label class="form-label">Nomor PPU</label>
        <input type="text" name="nomor_ppu" class="form-control"
               value="{{ old('nomor_ppu', $kar->nomor_ppu) }}" placeholder="Contoh: PPU-123/2025">
        <div class="form-text text-muted">Opsional. Maks. 120 karakter.</div>
      </div>

      <div class="col-md-6 d-flex align-items-center">
        <div class="form-check mt-4">
          <input class="form-check-input" type="checkbox" name="pengelompok" value="1" id="pengelompokCheck"
                 {{ (int)old('pengelompok', $kar->pengelompok) === 1 ? 'checked' : '' }}>
          <label class="form-check-label" for="pengelompokCheck">Pengelompok (grouping key)</label>
        </div>
      </div>
    </div>

    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary" type="submit">Update</button>
      <a class="btn btn-secondary" href="{{ route('master.karakteristik.index') }}">Kembali</a>
    </div>
  </form>
</div>
@endsection
