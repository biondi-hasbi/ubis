@extends('layouts.app')
@section('title','Master Karakteristik')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">🧬 Master Karakteristik</h4>
    <a href="{{ route('master.karakteristik.create') }}" class="btn btn-success">➕ Tambah Baru</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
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

    <div class="col-md-6">
      <label class="form-label">Cari</label>
      <input
        type="text"
        class="form-control"
        name="q"
        value="{{ request('q') }}"
        placeholder="Nama/Jenis/Kode/Stage/English/Nomor PPU">
    </div>

    <div class="col-md-2 d-flex align-items-end">
      <button class="btn btn-success me-2" type="submit">🔎 Filter</button>
      <a class="btn btn-outline-secondary" href="{{ route('master.karakteristik.index') }}">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:56px">#</th>
          <th>Komoditas</th>
          <th>Nama Karakteristik</th>
          <th>Jenis</th>
          <th>Kode</th>
          <th>Stage</th>
          <th>English</th>
          <th>Nomor PPU</th> {{-- kolom baru --}}
          <th>Pengelompok</th>
          <th style="width:120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($data as $i => $row)
        <tr>
          <td>{{ $data->firstItem() + $i }}</td>
          <td>{{ $row->komoditas->nama_komoditas ?? '-' }}</td>
          <td>{{ $row->nama_karakteristik }}</td>
          <td>{{ $row->jenis_karakteristik }}</td>
          <td>{{ $row->kode_pengamatan }}</td>
          <td>{{ $row->stage }}</td>
          <td>{{ $row->eng_nama_karateristik }}</td>
          <td>{{ $row->nomor_ppu ?? '-' }}</td> {{-- tampilkan nomor_ppu --}}
          <td>
            @if((int)$row->pengelompok===1)
              <span class="badge text-bg-success">Ya</span>
            @else
              <span class="badge text-bg-secondary">Tidak</span>
            @endif
          </td>
          <td>
            <a href="{{ route('master.karakteristik.edit', $row->id_karakteristik) }}" class="btn btn-sm btn-primary">Edit</a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="10" class="text-center text-muted">Belum ada data.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
      @if($data->total() > 0)
        Menampilkan {{ $data->firstItem() }}–{{ $data->lastItem() }} dari {{ $data->total() }} data
      @else
        Menampilkan 0–0 dari 0 data
      @endif
    </small>
    {{ $data->withQueryString()->links('pagination::bootstrap-5') }}
  </div>
</div>
@endsection
