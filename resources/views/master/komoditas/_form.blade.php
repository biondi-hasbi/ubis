@php $k = $komoditas; @endphp
<div class="row g-3">
  <div class="col-md-6">
    <label class="form-label">Nama Komoditas <span class="text-danger">*</span></label>
    <input type="text" name="nama_komoditas" class="form-control" required
           value="{{ old('nama_komoditas', $k->nama_komoditas) }}" placeholder="contoh: Padi">
  </div>
  <div class="col-md-6">
    <label class="form-label">PPU</label>
    <input type="text" name="ppu" class="form-control" value="{{ old('ppu', $k->ppu) }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">Botanical Name</label>
    <input type="text" name="botanical_name" class="form-control" value="{{ old('botanical_name', $k->botanical_name) }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">English Name</label>
    <input type="text" name="english_name" class="form-control" value="{{ old('english_name', $k->english_name) }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">No PVT</label>
    <input type="text" name="no_pvt" class="form-control" value="{{ old('no_pvt', $k->no_pvt) }}">
  </div>
  <div class="col-md-6">
    <label class="form-label">Tanggal</label>
    <input type="date" name="tanggal" class="form-control"
           value="{{ old('tanggal', $k->tanggal ? \Carbon\Carbon::parse($k->tanggal)->format('Y-m-d') : '') }}">
  </div>
  <div class="col-12">
    <label class="form-label">Adendum Baru</label>
    <input type="text" name="adendum_baru" class="form-control" value="{{ old('adendum_baru', $k->adendum_baru) }}">
  </div>
</div>
