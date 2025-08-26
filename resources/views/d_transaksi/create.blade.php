@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Input Data Transaksi</h2>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    <form method="POST" action="{{ route('d_transaksi.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label>Varietas</label>
            <select name="id_varietas" class="form-control" required>
                <option value="">Pilih Varietas</option>
                @foreach($varietas as $v)
                    <option value="{{ $v->id_varietas }}">{{ $v->nama_varietas }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Komoditas</label>
            <select name="id_komoditas" class="form-control" required>
                <option value="">Pilih Komoditas</option>
                @foreach($komoditas as $k)
                    <option value="{{ $k->id_komoditas }}">{{ $k->nama_komoditas }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Karakteristik</label>
            <select name="id_karakteristik" class="form-control" required>
                <option value="">Pilih Karakteristik</option>
                @foreach($karakteristik as $c)
                    <option value="{{ $c->id_karakteristik }}">{{ $c->nama_karakteristik }}</option>
                @endforeach
            </select>
        </div>
        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>
        <div class="form-group">
            <label>Foto</label>
            <input type="file" name="foto" class="form-control">
        </div>
        <div class="form-group">
            <label>Tanggal Input</label>
            <input type="date" name="tgl_input" class="form-control" required>
        </div>
        <div class="form-group">
            <label>Ekspresi</label>
            <input type="text" name="ekspresi" class="form-control">
        </div>
        <div class="form-group">
            <label>Note</label>
            <input type="text" name="note" class="form-control">
        </div>
        <button type="submit" class="btn btn-primary mt-3">Simpan</button>
    </form>
</div>
@endsection
