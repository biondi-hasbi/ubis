@php $row = $row ?? new \App\Models\MEkspresi(); @endphp

<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Karakteristik <span class="text-danger">*</span></label>
    <select name="id_karakteristik" class="form-select" required>
      <option value="">-- Pilih Karakteristik --</option>
      @foreach($karakteristik as $k)
        <option value="{{ $k->id_karakteristik }}"
          {{ (string)old('id_karakteristik', $row->id_karakteristik) === (string)$k->id_karakteristik ? 'selected' : '' }}>
          {{ $k->nama_karakteristik }} — ({{ $k->komoditas->nama_komoditas ?? '-' }})
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-6">
    <label class="form-label">No Note</label>
    <input type="text" name="no_note" class="form-control" value="{{ old('no_note', $row->no_note) }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Ekspresi <span class="text-danger">*</span></label>
    <input type="text" name="ekspresi" class="form-control" required value="{{ old('ekspresi', $row->ekspresi) }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">English (Ekspresi)</label>
    <input type="text" name="eng_ekspresi" class="form-control" value="{{ old('eng_ekspresi', $row->eng_ekspresi) }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Varietas Contoh</label>
    <input type="text" name="varietas_contoh" class="form-control" value="{{ old('varietas_contoh', $row->varietas_contoh) }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Inbrida Contoh</label>
    <input type="text" name="inbrida_contoh" class="form-control" value="{{ old('inbrida_contoh', $row->inbrida_contoh) }}">
  </div>
</div>
