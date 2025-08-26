@extends('layouts.app')

@section('title', 'Edit Master Varietas')

@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-success">✏️ Edit Master Varietas</h3>

    <form id="formEditVarietas" method="POST" enctype="multipart/form-data" action="{{ route('master.varietas.update', $id_varietas) }}">
        @csrf
        @method('PUT')

        <input type="hidden" name="id_komoditas" value="{{ $id_komoditas }}">
        <input type="hidden" name="tgl_input" value="{{ $tgl_input }}">

        <div class="mb-3">
            <label class="form-label fw-bold">Nama Varietas</label>
            <input type="text" class="form-control" name="nama_varietas" value="{{ $nama_varietas }}" required>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">No Sertifikat</label>
            <input type="text" class="form-control" name="no_sertifikat" value="{{ old('no_sertifikat') }}">
        </div>

        {{-- Grid karakteristik --}}
        @foreach($karakteristik as $jenis => $list)
            <h5 class="mt-4 text-primary">{{ $jenis }}</h5>
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 20%">Karakteristik</th>
                        <th style="width: 20%">Ekspresi</th>
                        <th style="width: 15%">Note</th>
                        <th style="width: 15%">Keterangan</th>
                        <th style="width: 15%">Varietas Contoh</th>
                        <th style="width: 15%">Foto</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($list as $kar)
                        @php $row = $existing[$kar->id_karakteristik] ?? []; @endphp
                        <tr>
                            <td>{{ $kar->nama_karakteristik }}</td>
                            <td>
                                <input type="text" name="data[{{ $kar->id_karakteristik }}][ekspresi]"
                                       class="form-control"
                                       value="{{ $row['ekspresi'] ?? '' }}">
                            </td>
                            <td>
                                <input type="text" name="data[{{ $kar->id_karakteristik }}][note]"
                                       class="form-control"
                                       value="{{ $row['note'] ?? '' }}">
                            </td>
                            <td>
                                <input type="text" name="data[{{ $kar->id_karakteristik }}][keterangan]"
                                       class="form-control"
                                       value="{{ $row['keterangan'] ?? '' }}">
                            </td>
                            <td>
                                <input type="text" name="data[{{ $kar->id_karakteristik }}][varietas_contoh]"
                                       class="form-control"
                                       value="{{ $row['varietas_contoh'] ?? '' }}">
                            </td>
                            <td>
                                @if(!empty($row['foto_url']))
                                    <div class="mb-2">
                                        <img src="{{ $row['foto_url'] }}" style="max-height:80px;" class="rounded shadow">
                                    </div>
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input"
                                               name="data[{{ $kar->id_karakteristik }}][hapus_foto]"
                                               value="1" id="hapusFoto{{ $kar->id_karakteristik }}">
                                        <label class="form-check-label" for="hapusFoto{{ $kar->id_karakteristik }}">
                                            Hapus Foto
                                        </label>
                                    </div>
                                    <input type="hidden" name="data[{{ $kar->id_karakteristik }}][foto_existing]"
                                           value="{{ $row['foto_path'] }}">
                                @endif
                                <input type="file" class="form-control"
                                       name="data[{{ $kar->id_karakteristik }}][foto]" accept="image/*">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach

        <div class="mt-4">
            <button type="submit" class="btn btn-success">💾 Simpan Perubahan</button>
            <a href="{{ route('master.varietas.index') }}" class="btn btn-secondary">⬅️ Kembali</a>
        </div>
    </form>
</div>
@endsection
