@extends('layouts.app')
@section('title','Edit Komoditas')
@section('content')
<div class="container py-4" style="max-width:820px;">
  <h4 class="mb-3 text-primary">✏️ Edit Komoditas</h4>
  @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif
  <form method="POST" action="{{ route('master.komoditas.update', $komoditas->id_komoditas) }}">
    @csrf
    @method('PUT')
    @include('master.komoditas._form', ['komoditas' => $komoditas])
    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary" type="submit">Update</button>
      <a class="btn btn-secondary" href="{{ route('master.komoditas.index') }}">Kembali</a>
    </div>
  </form>
</div>
@endsection
