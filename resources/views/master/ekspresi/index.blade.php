@extends('layouts.app')
@section('title','Master Ekspresi')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">🧾 Master Ekspresi</h4>
    <a href="{{ route('master.ekspresi.create') }}" class="btn btn-success">➕ Tambah Baru</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

<form method="GET" class="row g-2 mb-3">
  {{-- Komoditas --}}
  <div class="col-md-3">
    <label class="form-label">Komoditas</label>
    <select class="form-select" name="id_komoditas" onchange="this.form.submit()">
      <option value="">— Semua —</option>
      @foreach($komoditas as $k)
        <option value="{{ $k->id_komoditas }}"
          {{ (string)$k->id_komoditas === (string)request('id_komoditas') ? 'selected' : '' }}>
          {{ $k->nama_komoditas }}
        </option>
      @endforeach
    </select>
  </div>

  {{-- Karakteristik (tergantung komoditas) --}}
  <div class="col-md-4">
    <label class="form-label">Karakteristik</label>
    <select class="form-select" name="id_karakteristik" onchange="this.form.submit()"
            {{ request('id_komoditas') ? '' : 'disabled' }}>
      <option value="">— Semua —</option>
      @foreach($karakteristik as $kar)
        <option value="{{ $kar->id_karakteristik }}"
          {{ (string)$kar->id_karakteristik === (string)request('id_karakteristik') ? 'selected' : '' }}>
          {{ $kar->nama_karakteristik }} — ({{ $kar->komoditas->nama_komoditas ?? '-' }})
        </option>
      @endforeach
    </select>
    @if(!request('id_komoditas'))
      <div class="form-text">Pilih komoditas dulu untuk memunculkan daftar karakteristik.</div>
    @endif
  </div>

  {{-- Keyword --}}
  <div class="col-md-3">
    <label class="form-label">Cari</label>
    <input type="text" class="form-control" name="q" value="{{ request('q') }}"
           placeholder="no_note / ekspresi / english / varietas / inbrida">
  </div>

  <div class="col-md-2 d-flex align-items-end">
    <button class="btn btn-success me-2" type="submit">🔎 Filter</button>
    <a class="btn btn-outline-secondary" href="{{ route('master.ekspresi.index') }}">Reset</a>
  </div>
</form>


  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:56px">#</th>
          <th>Karakteristik</th>
          <th>Ekspresi</th>
          <th>No Note</th>
          <th>English</th>
          <th>Varietas Contoh</th>
          <th>Inbrida Contoh</th>
          <th style="width:120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($data as $i => $row)
          <tr>
            <td>{{ $data->firstItem() + $i }}</td>
            <td>{{ $row->karakteristik->nama_karakteristik ?? '-' }}</td>
            <td>{{ $row->ekspresi }}</td>
            <td>{{ $row->no_note }}</td>
            <td>{{ $row->eng_ekspresi }}</td>
            <td>{{ $row->varietas_contoh }}</td>
            <td>{{ $row->inbrida_contoh }}</td>
            <td>
              <a href="{{ route('master.ekspresi.edit', $row->id_note) }}" class="btn btn-sm btn-primary">Edit</a>
            </td>
          </tr>
        @empty
          <tr><td colspan="8" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">Menampilkan {{ $data->count() }} dari {{ $data->total() }} data</small>
    {{ $data->links() }}
  </div>
</div>
@endsection
