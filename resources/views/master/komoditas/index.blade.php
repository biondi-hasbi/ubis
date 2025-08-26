@extends('layouts.app')
@section('title','Master PPU')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">🌾 Master PPU</h4>
    <a href="{{ route('master.komoditas.create') }}" class="btn btn-success">➕ Tambah Baru</a>
  </div>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-9">
      <input type="text" class="form-control" name="q" value="{{ $q }}"
             placeholder="Cari nama / botanical / english / PPU / No PVT">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button class="btn btn-success me-2" type="submit">🔎 Cari</button>
      <a class="btn btn-outline-secondary" href="{{ route('master.komoditas.index') }}">Reset</a>
    </div>
  </form>

  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
      <thead class="table-light">
        <tr>
          <th style="width:56px">#</th>
          <th>Nama Komoditas</th>
          <th>PPU</th>
          <th>Botanical</th>
          <th>English</th>
          <th>No PVT</th>
          <th>Tanggal</th>
          <th>Adendum Baru</th>
          <th style="width:120px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($komoditas as $i => $k)
        <tr>
          <td>{{ $komoditas->firstItem() + $i }}</td>
          <td>{{ $k->nama_komoditas }}</td>
          <td>{{ $k->ppu }}</td>
          <td>{{ $k->botanical_name }}</td>
          <td>{{ $k->english_name }}</td>
          <td>{{ $k->no_pvt }}</td>
          <td>{{ $k->tanggal ? \Carbon\Carbon::parse($k->tanggal)->format('Y-m-d') : '-' }}</td>
          <td>{{ \Illuminate\Support\Str::limit($k->adendum_baru, 40) }}</td>
          <td>
            <a href="{{ route('master.komoditas.edit', $k->id_komoditas) }}" class="btn btn-sm btn-primary">Edit</a>
          </td>
        </tr>
        @empty
        <tr><td colspan="9" class="text-center text-muted">Belum ada data.</td></tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center mt-3">
    <small class="text-muted">
      @if($komoditas->total() > 0)
        Menampilkan {{ $komoditas->firstItem() }}–{{ $komoditas->lastItem() }} dari {{ $komoditas->total() }} data
      @else
        Menampilkan 0–0 dari 0 data
      @endif
    </small>
    {{ $komoditas->withQueryString()->links('pagination::bootstrap-5') }}
  </div>


</div>
@endsection
