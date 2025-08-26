@extends('layouts.app')
@section('title','Master Varietas')
@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">🌿 Master Varietas</h4>
  </div>

  <form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
      <label class="form-label">Komoditas</label>
      <select class="form-select" name="id_komoditas" onchange="this.form.submit()">
        <option value="">— Semua —</option>
        @foreach($komoditas as $k)
          <option value="{{ $k->id_komoditas }}" {{ (string)$k->id_komoditas===(string)$idk?'selected':'' }}>
            {{ $k->nama_komoditas }}
          </option>
        @endforeach
      </select>
    </div>
    <div class="col-md-5">
      <label class="form-label">Cari Varietas</label>
      <input type="text" class="form-control" name="q" value="{{ $q }}" placeholder="ketik nama varietas lalu Enter">
    </div>
    <div class="col-md-3 d-flex align-items-end">
      <button class="btn btn-success me-2" type="submit">🔎 Filter</button>
      <a class="btn btn-outline-secondary" href="{{ route('master.varietas.index') }}">Reset</a>
    </div>
  </form>

  @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      ✅ {{ session('success') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
      ⚠️ {{ session('error') }}
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
  @endif

  <div class="table-responsive">
    <table class="table table-sm table-striped align-middle">
            <thead class="table-light">
        <tr>
          <th style="width:60px">#</th>
          <th>Nama Varietas</th>
          <th>Komoditas</th>
          <th>Status</th> {{-- sebelumnya Status ID --}}
          <th>Karakteristik Terisi</th>
          <th style="width:140px">Aksi</th>
        </tr>
      </thead>
      <tbody>
        @forelse($varietas as $i => $v)
          <tr>
            <td>{{ $varietas->firstItem() + $i }}</td>
            <td>{{ $v->nama_varietas }}</td>
            <td>{{ $v->komoditas->nama_komoditas ?? '-' }}</td>
            <td>{{ $v->statusRef->status ?? '-' }}</td> {{-- tampilkan teks status --}}
            <td><span class="badge text-bg-secondary">{{ $v->jumlah_karakteristik }}</span></td>
            <td>
              <a href="{{ route('master.varietas.edit', $v->id_varietas) }}" class="btn btn-sm btn-primary">Edit</a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="6" class="text-center text-muted">Belum ada varietas yang diinput.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>

  <div class="d-flex justify-content-between align-items-center">
    <small class="text-muted">
      Menampilkan {{ $varietas->count() }} dari {{ $varietas->total() }} data
    </small>
    {{ $varietas->links() }}
  </div>
</div>
@endsection
