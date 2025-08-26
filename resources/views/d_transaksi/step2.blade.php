@extends('layouts.app')
@section('title', 'Input Data - Step 2')
@section('content')
<h3 class="mb-4" style="color:#39882f">
    <span style="font-size:1.2em;">🌱</span>
    Input Transaksi – Grid Karakteristik
</h3>

<div id="ajaxAlert" aria-live="polite"></div>

<form id="formGrid" enctype="multipart/form-data" autocomplete="off">
    @csrf
    <input type="hidden" name="id_komoditas" value="{{ $id_komoditas }}">
    <input type="hidden" name="nama_varietas" value="{{ $nama_varietas }}">
    <input type="hidden" name="id_stat_varietas" value="{{ $id_stat_varietas }}">
    <input type="hidden" name="pemilik_varietas" value="{{ $pemilik_varietas ?? '' }}">

    <div class="mb-3 row align-items-center g-2">
        <label class="col-sm-2 col-form-label fw-semibold" style="color:#3d6631" for="tgl_input">Tanggal Input</label>
        <div class="col-sm-3">
            <input type="date" id="tgl_input" name="tgl_input" value="{{ $tgl_input }}" class="form-control form-control-sm border-success" required>
        </div>

        {{-- 🆕 Tahun Uji --}}
        <label class="col-sm-2 col-form-label fw-semibold text-sm-end" style="color:#3d6631" for="tahun_uji">Tahun Uji</label>
        <div class="col-sm-2">
            <input type="number"
                   id="tahun_uji"
                   name="tahun_uji"
                   class="form-control form-control-sm border-success"
                   value="{{ (int)($tahun_uji ?? date('Y')) }}"
                   min="1900"
                   max="{{ date('Y') }}"
                   required>
        </div>
    </div>

    @php
        $PVT_ID = $PVT_ID ?? -1;
        $isPvt  = ((int)$id_stat_varietas === (int)$PVT_ID);
    @endphp

    @if($isPvt)
    <div class="mb-3 row align-items-center">
        <label class="col-sm-2 col-form-label fw-semibold" style="color:#3d6631" for="no_sertifikat">Nomor Sertifikat (PVT)</label>
        <div class="col-sm-4">
            <input type="text"
                   id="no_sertifikat"
                   name="no_sertifikat"
                   class="form-control form-control-sm border-success"
                   value="{{ old('no_sertifikat', $no_sertifikat ?? '') }}"
                   placeholder="Contoh: 123/ABC/2025"
                   required>
            <div class="form-text">Gunakan format resmi PVT, mis. 123/ABC/2025.</div>
        </div>
    </div>
    @else
        <input type="hidden" name="no_sertifikat" value="">
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle" id="karakteristik-table">
            <thead class="table-success align-middle">
                <tr>
                    <th style="width: 16%">Karakteristik</th>
                    <th style="width: 16%">Ekspresi</th>
                    <th style="width: 16%">Note</th>
                    <th style="width: 16%">Keterangan</th>
                    <th style="width: 16%">Varietas Contoh</th>
                    <th style="width: 10%">Foto</th>
                    <th style="width: 10%">Preview</th>
                </tr>
            </thead>
            <tbody>
            @foreach($karakteristik as $jenis => $listKarakteristik)
                <tr class="table-group">
                    <td colspan="7">
                        <span class="group-icon">🪴</span>
                        <span class="fw-semibold">{{ $jenis }}</span>
                    </td>
                </tr>
                @foreach($listKarakteristik as $c)
                <tr>
                    <td>
                        <span class="karak-nama">{{ $c->nama_karakteristik }}</span>
                        @if((int)($c->pengelompok ?? 0) === 1)
                            <span class="badge bg-light text-success border ms-1" style="font-weight:600;">Pengelompokan</span>
                        @endif
                        <input type="hidden" name="data[{{$c->id_karakteristik}}][id_karakteristik]" value="{{ $c->id_karakteristik }}">
                    </td>

                    {{-- EKSPRESI --}}
                    <td>
                        <div class="input-group input-group-sm">
                            <select class="form-select ekspresi-dropdown"
                                    aria-label="Pilih ekspresi untuk {{ $c->nama_karakteristik }}"
                                    data-input="ekspresiInput{{$c->id_karakteristik}}"
                                    data-note-input="noteInput{{$c->id_karakteristik}}"
                                    data-varietas-input="varietasContoh{{$c->id_karakteristik}}">
                                <option value="">Pilih ekspresi</option>
                                @foreach($c->ekspresi_list as $e)
                                    <option value="{{ $e->ekspresi }}"
                                        data-note="{{ $e->no_note }}"
                                        data-varietas="{{ $e->varietas_contoh }}">
                                        {{ $e->ekspresi }}
                                    </option>
                                @endforeach
                                <option value="__other__">Lainnya…</option>
                            </select>
                            <input type="text"
                                   class="form-control ms-1 ekspresi-input"
                                   name="data[{{$c->id_karakteristik}}][ekspresi]"
                                   id="ekspresiInput{{$c->id_karakteristik}}"
                                   placeholder="Ekspresi lain"
                                   autocomplete="off"
                                   readonly>
                        </div>
                    </td>

                    {{-- NOTE --}}
                    <td>
                        <input type="text"
                               class="form-control form-control-sm note-input"
                               name="data[{{$c->id_karakteristik}}][note]"
                               id="noteInput{{$c->id_karakteristik}}"
                               placeholder="Note (otomatis/manual)"
                               readonly>
                    </td>

                    {{-- KETERANGAN (manual bebas) --}}
                    <td>
                        <input type="text"
                               class="form-control form-control-sm keterangan-input"
                               name="data[{{$c->id_karakteristik}}][keterangan]"
                               id="ketInput{{$c->id_karakteristik}}"
                               placeholder="Keterangan tambahan">
                    </td>

                    {{-- VARIETAS CONTOH --}}
                    <td>
                        <input type="text" class="form-control form-control-sm border-success varietas-contoh-input"
                            id="varietasContoh{{$c->id_karakteristik}}"
                            name="data[{{$c->id_karakteristik}}][varietas_contoh]"
                            placeholder="Varietas Contoh (otomatis)">
                    </td>

                    {{-- FOTO --}}
                    <td>
                        <div class="d-flex gap-2 align-items-center">
                            <input type="file" class="form-control file-input form-control-sm border-success"
                                name="data[{{$c->id_karakteristik}}][foto]"
                                accept="image/*"
                                data-preview="preview{{$c->id_karakteristik}}"
                                data-karakteristik="{{ $c->nama_karakteristik }}"
                                data-clear-btn="clearBtn{{$c->id_karakteristik}}">
                            <button type="button" class="btn btn-outline-secondary btn-sm d-none" id="clearBtn{{$c->id_karakteristik}}">Hapus</button>
                        </div>
                        <small class="text-muted">Maks 3 MB. JPG/PNG/WebP.</small>
                    </td>

                    {{-- PREVIEW --}}
                    <td class="text-center">
                        <img id="preview{{$c->id_karakteristik}}"
                             src=""
                             alt="Preview"
                             class="img-preview"
                             style="display:none;"
                             data-karakteristik="{{ $c->nama_karakteristik }}">
                    </td>
                </tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4 d-flex justify-content-end gap-2">
        <button type="button" class="btn btn-outline-secondary px-4 py-2 fs-6" id="btnDraft" style="border-radius:9px;">💾 Simpan Draft Lokal</button>
        <button type="submit" class="btn btn-success px-5 py-2 fs-6 shadow-sm" id="btnSubmit" style="border-radius:9px;">
            💾 Simpan Semua <span style="font-size:1.2em;">🌿</span>
        </button>
    </div>
</form>

<!-- Modal Loading -->
<div class="modal fade" id="modalLoading" tabindex="-1" aria-labelledby="modalLoadingLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #e9f8ed;">
      <div class="modal-body text-center py-4">
        <div class="spinner-border text-success mb-2" role="status" aria-hidden="true"></div>
        <div style="font-size:1.1em;color:#277d44;">Menyimpan data, mohon tunggu...</div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Success -->
<div class="modal fade" id="modalSuccess" tabindex="-1" aria-labelledby="modalSuccessLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content" style="background: #e9f8ed;">
      <div class="modal-body text-center py-4">
        <div class="mb-2"><span style="font-size:2.4em; color:#31b857;">✅</span></div>
        <div id="successMessage" style="font-size:1.11em; color:#277d44;">Data berhasil disimpan!</div>
        <div class="mt-2 text-muted" style="font-size:0.98em;">Mengalihkan ke halaman utama...</div>
      </div>
    </div>
  </div>
</div>

<!-- Modal Preview Foto -->
<div class="modal fade" id="modalFotoPreview" tabindex="-1" aria-labelledby="modalFotoPreviewLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-body text-center p-2">
        <div id="modalKarakteristikLabel" class="mb-2 fw-semibold" style="font-size:1.07em;color:#1761a0;"></div>
        <img id="imgModalPreview" src="" alt="Preview Besar" style="max-width:95%;max-height:70vh;border-radius:12px;">
      </div>
      <div class="modal-footer py-2">
        <button type="button" class="btn btn-secondary btn-sm px-4" data-bs-dismiss="modal">Tutup</button>
      </div>
    </div>
  </div>
</div>

<style>
    #karakteristik-table th, #karakteristik-table td {
        vertical-align: middle !important;
        font-size: 0.96rem;
    }
    .table-group td {
        background: #eaf9f1 !important;
        border-bottom: 2px solid #c6f1ce;
        font-size: 1rem;
        color: #227a3b;
        letter-spacing: 0.5px;
    }
    .group-icon { font-size: 1.1em; margin-right: 5px; vertical-align: middle; }
    .karak-nama { font-weight: 500; color: #246f32; }
    .img-preview {
        max-width: 60px; max-height: 60px; border-radius: 8px; border: 1px solid #b1dfbb;
        background: #f4fbf3; box-shadow: 0 1px 2px rgba(54,125,86,0.08); cursor: pointer;
        transition: box-shadow .15s, border-color .15s;
    }
    .img-preview:hover { box-shadow: 0 3px 16px rgba(54,125,86,0.12); filter: brightness(1.06); border-color: #4dbb6b; }
    .form-control-sm { font-size: 0.97rem; }
    .border-success { border-color: #76d17d !important; }
    .table-success > :not(caption) > * > * { background-color: #e5f6eb !important; }
</style>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
$(function(){
    let dirty = false;

    function markDirty(){ dirty = true; }
    $(document).on('input change', '#formGrid :input', markDirty);

    // Clamp Tahun Uji saat blur (1900..tahun berjalan)
    const currentYear = new Date().getFullYear();
    $('#tahun_uji').on('blur', function(){
        let v = parseInt($(this).val(), 10);
        if (isNaN(v)) return;
        if (v < 1900) v = 1900;
        if (v > currentYear) v = currentYear;
        $(this).val(v);
    });

    // Ekspresi => isi input & note otomatis
    $('.ekspresi-dropdown').on('change', function(){
        const $opt = $(this).find('option:selected');
        const val = $opt.val() || '';
        const inputId = $(this).data('input');
        const noteInputId = $(this).data('note-input');
        const varietasInputId = $(this).data('varietas-input');
        const note = $opt.data('note') || '';
        const varietas = $opt.data('varietas') || '';

        if(val === '__other__'){
            $('#' + inputId).val('').prop('readonly', false).focus();
            $('#' + noteInputId).val('').prop('readonly', false);
        } else if(val){
            $('#' + inputId).val(val).prop('readonly', true);
            $('#' + noteInputId).val(note).prop('readonly', true);
        } else {
            $('#' + inputId).val('').prop('readonly', true);
            $('#' + noteInputId).val('').prop('readonly', true);
        }
        $('#' + varietasInputId).val(varietas);
    });

    // File preview + validasi
    $('.file-input').on('change', function() {
        const input = this;
        const previewId = $(input).data('preview');
        const clearBtnId = $(input).data('clear-btn');
        const namaKarakteristik = $(input).data('karakteristik');
        const $preview = $('#' + previewId);
        const $clearBtn = $('#' + clearBtnId);

        if (!input.files || !input.files[0]) {
            $preview.hide().attr('src','');
            $clearBtn.addClass('d-none');
            return;
        }

        const file = input.files[0];
        const okTypes = ['image/jpeg','image/png','image/webp'];
        if (!okTypes.includes(file.type) || file.size > 3 * 1024 * 1024) {
            $(input).val('');
            $preview.hide().attr('src','');
            $clearBtn.addClass('d-none');
            $('#ajaxAlert').html('<div class="alert alert-warning">File harus JPG/PNG/WebP dan ≤ 3 MB.</div>');
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            $preview.attr('src', e.target.result).show().attr('data-karakteristik', namaKarakteristik);
            $clearBtn.removeClass('d-none');
        }
        reader.readAsDataURL(file);
    });

    // Hapus foto
    $(document).on('click', 'button[id^="clearBtn"]', function(){
        const id = $(this).attr('id').replace('clearBtn','');
        const $file = $('input[name="data['+id+'][foto]"]');
        const previewId = 'preview' + id;
        $file.val('');
        $('#' + previewId).hide().attr('src','');
        $(this).addClass('d-none');
    });

    // Klik thumbnail => modal
    $(document).on('click', '.img-preview', function() {
        const src = $(this).attr('src');
        const karakteristik = $(this).data('karakteristik') || '';
        if (src) {
            $('#imgModalPreview').attr('src', src);
            $('#modalKarakteristikLabel').text(karakteristik);
            new bootstrap.Modal(document.getElementById('modalFotoPreview')).show();
        }
    });

    // Simpan draft lokal (localStorage)
    $('#btnDraft').on('click', function(){
        const raw = $('#formGrid').serializeArray();
        localStorage.setItem('gridDraft', JSON.stringify(raw));
        $('#ajaxAlert').html('<div class="alert alert-success">Draft lokal disimpan di browser.</div>');
        dirty = false;
    });

    // Peringatan saat keluar jika ada perubahan
    window.addEventListener('beforeunload', function (e) {
        if (!dirty) return;
        e.preventDefault();
        e.returnValue = '';
    });

    // AJAX submit
    $('#formGrid').on('submit', function(e){
        e.preventDefault();
        const formData = new FormData(this);

        const modalLoading = new bootstrap.Modal(document.getElementById('modalLoading'));
        modalLoading.show();

        $('#btnSubmit').prop('disabled', true);

        $.ajax({
            url: '{{ route('input_transaksi.save') }}',
            method: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            success: function(res){
                modalLoading.hide();
                $('#btnSubmit').prop('disabled', false);
                if(res && res.success){
                    $('#successMessage').text(res.message || 'Data berhasil disimpan!');
                    const modalSuccess = new bootstrap.Modal(document.getElementById('modalSuccess'));
                    modalSuccess.show();
                    dirty = false;
                    setTimeout(function(){
                        modalSuccess.hide();
                        if (res.redirect) {
                            window.location.href = res.redirect;
                        }
                    }, 1600);
                } else {
                    const msg = (res && res.message) ? res.message : 'Gagal menyimpan data (response tidak valid).';
                    $('#ajaxAlert').html('<div class="alert alert-danger">'+msg+'</div>');
                }
            },
            error: function(xhr){
                modalLoading.hide();
                $('#btnSubmit').prop('disabled', false);
                let errorMsg = 'Gagal simpan data!';
                if(xhr.status===422 && xhr.responseJSON && xhr.responseJSON.errors){
                    errorMsg += '<ul>';
                    $.each(xhr.responseJSON.errors, function(key, val){
                        errorMsg += '<li>'+val+'</li>';
                    });
                    errorMsg += '</ul>';
                } else if (xhr.responseJSON && xhr.responseJSON.message){
                    errorMsg += ' ' + xhr.responseJSON.message;
                }
                $('#ajaxAlert').html('<div class="alert alert-danger">'+errorMsg+'</div>');
            }
        });
    });
});
</script>
@endsection
