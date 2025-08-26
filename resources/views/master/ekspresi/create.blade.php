@extends('layouts.app')
@section('title','Tambah Ekspresi')

@section('content')
<div class="container py-4" style="max-width:920px;">
  <h4 class="mb-3 text-success">➕ Tambah Ekspresi</h4>

  @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('master.ekspresi.store') }}">
    @csrf
    @include('master.ekspresi._form', ['karakteristik' => $karakteristik, 'row' => $row])
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-success" type="submit">Simpan</button>
      <a class="btn btn-secondary" href="{{ route('master.ekspresi.index') }}">Kembali</a>
    </div>
  </form>
</div>
@endsection
