@extends('layouts.app')
@section('title','Edit Ekspresi')

@section('content')
<div class="container py-4" style="max-width:920px;">
  <h4 class="mb-3 text-primary">✏️ Edit Ekspresi</h4>

  @if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
  @endif

  <form method="POST" action="{{ route('master.ekspresi.update', $row->id_note) }}">
    @csrf
    @method('PUT')

    {{-- Bawa kembali filter yang sedang aktif --}}
    <input type="hidden" name="id_komoditas" value="{{ request('id_komoditas') }}">
    <input type="hidden" name="id_karakteristik" value="{{ request('id_karakteristik') }}">
    <input type="hidden" name="q" value="{{ request('q') }}">

    @include('master.ekspresi._form', ['karakteristik' => $karakteristik, 'row' => $row])

    <div class="mt-3 d-flex gap-2">
      <button class="btn btn-primary" type="submit">Update</button>

      {{-- Tombol kembali mempertahankan query filter --}}
      <a class="btn btn-secondary"
         href="{{ route('master.ekspresi.index', request()->only(['id_komoditas','id_karakteristik','q'])) }}">
        Kembali
      </a>
    </div>
  </form>
</div>
@endsection
