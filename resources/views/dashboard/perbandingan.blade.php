@extends('layouts.app')
@section('title', 'Perbandingan Varietas')
@section('content')
<div class="container py-4">
    <h3 class="mb-4 text-success"><span style="font-size:1.15em;">🌱</span> Dashboard Perbandingan Varietas</h3>
    <form id="formPerbandingan">
        <div class="row mb-3">
            <div class="col-md-4">
                <label class="fw-bold mb-1">Komoditas</label>
                <select class="form-select select2-komoditas" id="selectKomoditas" required>
                    <option value=""></option>
                    @foreach($komoditas as $k)
                        <option value="{{ $k->id_komoditas }}">{{ $k->nama_komoditas }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="fw-bold mb-1">Varietas Utama</label>
                <div class="input-group">
                    <select class="form-select" id="selectVarietasUtama" required>
                        <option value="">Pilih Varietas Utama</option>
                    </select>
                    <button type="button" class="btn btn-outline-secondary" id="btnGantiUtama" style="display:none;">
                        <i class="bi bi-arrow-repeat"></i> Ganti
                    </button>
                </div>
            </div>
            <div class="col-md-4 d-flex align-items-end">
                <button class="btn btn-outline-success" type="button" id="btnTambahPembanding" disabled>
                    + Tambah Varietas Pembanding
                </button>
            </div>
        </div>

        <div class="row mt-3">
            <div class="col-md-4">
                <div id="saranPembanding">
                    <!-- Usulan varietas pembanding otomatis muncul di sini -->
                </div>
            </div>
            <div class="col-md-8">
                <label class="fw-bold mb-2">Varietas Pembanding</label>
                <div id="listPembanding" class="d-flex flex-wrap gap-2"></div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col text-end d-flex justify-content-end gap-2">
                <button class="btn btn-success px-4" type="submit" id="btnBandingkan" disabled>
                    🔍 Compare / Bandingkan
                </button>
                <a href="{{ route('input_transaksi.step1') }}" class="btn btn-primary px-4 ms-2">
                    <i class="bi bi-plus-lg"></i> Tambah Data
                </a>
            </div>
        </div>
    </form>

    <div class="mt-4" id="hasilTabelPerbandingan"></div>
</div>

<!-- Modal tambah pembanding manual -->
<div class="modal fade" id="modalTambahPembanding" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h6 class="modal-title">Cari & Tambah Varietas Pembanding</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <select class="form-select" id="pilihPembandingManual" style="width:100%;">
          <option value="">Pilih Varietas</option>
        </select>
      </div>
      <div class="modal-footer py-2">
        <button class="btn btn-success" type="button" id="btnTambahManual">Tambah</button>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
      </div>
    </div>
  </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<!-- Bootstrap JS (WAJIB setelah jQuery) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Select2 CSS/JS (sama seperti Step 1) -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
/* ====== ROUTES: gunakan URL relatif supaya aman di ngrok/https ====== */
const ROUTES = {
  getVarietas: "{{ route('getVarietas.byKomoditas', [], false) }}",
  saran: "{{ route('perbandingan.saran', [], false) }}",
  tabel: "{{ route('perbandingan.tabel', [], false) }}",
};

/* ====== CSRF untuk semua AJAX (aman untuk POST) ====== */
$.ajaxSetup({
  headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '' }
});

let varietasPembanding = [];
let saranPembandingData = [];

function updateButtonState() {
    $('#btnBandingkan').prop('disabled', varietasPembanding.length === 0);
    $('#btnTambahPembanding').prop('disabled', !$('#selectVarietasUtama').val());
}

/* --- Init Select2 (Komoditas + Pembanding Manual) --- */
$(function(){
    $('.select2-komoditas').select2({
        placeholder: "Ketik komoditas, misal: Kentang",
        allowClear: true,
        width: '100%',
        dropdownParent: $('.container').first()
    });

    $('#pilihPembandingManual').select2({
        placeholder: "Ketik nama varietas",
        allowClear: true,
        width: '100%',
        dropdownParent: $('#modalTambahPembanding')
    });
});

/* --- Load Varietas ketika pilih Komoditas --- */
$('#selectKomoditas').change(function() {
    let idk = $(this).val();
    $('#selectVarietasUtama').prop('disabled', false).html('<option value="">Pilih Varietas Utama</option>');
    varietasPembanding = [];
    $('#listPembanding').empty();
    $('#hasilTabelPerbandingan').empty();
    $('#btnGantiUtama').hide();
    updateButtonState();
    if (!idk) return;

    $.getJSON(ROUTES.getVarietas, { id_komoditas: idk }, function(data) {
        for (let v of data) {
            const label = v.label || `${v.nama_varietas} - ${(v.status_varietas||'-')} - ${(v.tahun_uji_latest||'-')}`;
            $('#selectVarietasUtama').append(`<option value="${v.id_varietas}">${label}</option>`);
        }
    });
});

/* --- Setelah pilih varietas utama, kunci dropdown, tampilkan tombol Ganti --- */
$('#selectVarietasUtama').change(function() {
    let idk = $('#selectKomoditas').val();
    let idv = $(this).val();
    $('#hasilTabelPerbandingan').empty();
    $('#listPembanding').empty();
    varietasPembanding = [];
    updateButtonState();
    if (!idv) {
        $('#saranPembanding').empty();
        $('#btnGantiUtama').hide();
        return;
    }
    $('#selectVarietasUtama').prop('disabled', true);
    $('#btnGantiUtama').show();

    $.post(ROUTES.saran, {
        id_komoditas: idk,
        id_varietas: idv
    }, function(res) {
        let html = '';
        saranPembandingData = Array.isArray(res.saran) ? res.saran : [];

        // Getter robust untuk nama field dari backend
        const getGrouped = (it) =>
            it.sama_kelompok ?? it.jumlah_sama_kelompok ?? it.jumlah_sama_grouped ?? it.grouped ?? 0;

        const getNonGrouped = (it) =>
            it.sama_non_kelompok ?? it.sama_nonkelompok ?? it.jumlah_sama_non_kelompok
            ?? it.jumlah_sama_nonkelompok ?? it.jumlah_sama_ungrouped ?? it.ungrouped ?? 0;

        // Urutkan: kelompok desc, lalu non-kelompok desc, kemudian nama
        saranPembandingData.sort((a, b) => {
            const ga = getGrouped(a), gb = getGrouped(b);
            const na = getNonGrouped(a), nb = getNonGrouped(b);
            if (gb !== ga) return gb - ga;
            if (nb !== na) return nb - na;
            return (a.nama_varietas || '').localeCompare(b.nama_varietas || '');
        });

        if (saranPembandingData.length === 0) {
            html = '<div class="text-muted fst-italic">Tidak ditemukan usulan pembanding</div>';
        } else {
            saranPembandingData.forEach((item, idx) => {
                const g = getGrouped(item);
                const n = getNonGrouped(item);
                const tahun  = (item.tahun_uji_latest ?? item.tahun_uji ?? '-');
                const status = (item.status_varietas ?? '-');
                const label  = item.label || `${item.nama_varietas} - ${status} - ${tahun}`;
                const safeLabel = String(label).replace(/'/g, "\\'");
                html += `
                    <div class="d-flex align-items-center mb-2">
                        <span class="me-2">
                            <strong>Usulan ${idx + 1}:</strong> <b>${label}</b>
                            <span class="badge bg-success ms-2">Kelompok: ${g}</span>
                            <span class="badge bg-primary ms-1">Non: ${n}</span>
                        </span>
                        <button type="button" class="btn btn-outline-success btn-sm ms-2"
                                onclick="masukkanPembanding(${item.id_varietas}, '${safeLabel}')">
                            Masukkan ke Pembanding
                        </button>
                    </div>`;
            });
        }
        $('#saranPembanding').html(html);
        updateButtonState();
    }, 'json');
});

/* --- Tombol Ganti Varietas Utama --- */
$('#btnGantiUtama').click(function(){
    $('#selectVarietasUtama').prop('disabled', false).val('');
    $('#btnGantiUtama').hide();
    $('#saranPembanding').empty();
    $('#listPembanding').empty();
    varietasPembanding = [];
    $('#hasilTabelPerbandingan').empty();
    updateButtonState();
});

/* --- Fungsi masukkan usulan ke list pembanding (pakai LABEL) --- */
function masukkanPembanding(id, label) {
    if (varietasPembanding.find(v => String(v.id) === String(id))) return;
    varietasPembanding.push({id, label});
    renderListPembanding();
    updateButtonState();
}

/* --- Tambah pembanding manual --- */
$('#btnTambahPembanding').click(function(){
    let idk = $('#selectKomoditas').val();
    if (!idk) return;
    $('#pilihPembandingManual').html('<option value="">Pilih Varietas</option>');
    $.getJSON(ROUTES.getVarietas, { id_komoditas: idk }, function(data){
        for (let v of data) {
            if ($('#selectVarietasUtama').val() == v.id_varietas) continue;
            if (varietasPembanding.find(x => String(x.id) === String(v.id_varietas))) continue;
            const label = v.label || `${v.nama_varietas} - ${(v.status_varietas||'-')} - ${(v.tahun_uji_latest||'-')}`;
            $('#pilihPembandingManual').append(`<option value="${v.id_varietas}" data-label="${label}">${label}</option>`);
        }
        $('#pilihPembandingManual').val(null).trigger('change');
        new bootstrap.Modal(document.getElementById('modalTambahPembanding')).show();
    });
});

$('#btnTambahManual').click(function(){
    let id = $('#pilihPembandingManual').val();
    let label = $('#pilihPembandingManual option:selected').data('label')
             || $('#pilihPembandingManual option:selected').text();
    if (id && !varietasPembanding.find(v => String(v.id) === String(id))) {
        varietasPembanding.push({id, label});
        renderListPembanding();
        updateButtonState();
        bootstrap.Modal.getInstance(document.getElementById('modalTambahPembanding')).hide();
    }
});

/* --- Render List Pembanding --- */
function renderListPembanding() {
    $('#listPembanding').html('');
    for (let i=0; i<varietasPembanding.length; i++) {
        let v = varietasPembanding[i];
        const text = v.label || v.nama || '';
        $('#listPembanding').append(`
            <span class="badge bg-success py-2 px-3 me-2 mb-2">
                ${text}
                <button type="button" class="btn btn-close btn-close-white btn-sm ms-1" style="float:right;font-size:0.8em" onclick="hapusPembanding(${v.id})"></button>
            </span>
        `);
    }
}
function hapusPembanding(id) {
    varietasPembanding = varietasPembanding.filter(v => String(v.id) !== String(id));
    renderListPembanding();
    updateButtonState();
}

/* --- Submit Bandingkan --- */
$('#formPerbandingan').submit(function(e){
    e.preventDefault();
    if (!$('#selectKomoditas').val() || !$('#selectVarietasUtama').val() || varietasPembanding.length == 0) {
        alert('Pilih semua filter dan minimal 1 pembanding!');
        return false;
    }
    let id_varietas = [$('#selectVarietasUtama').val(), ...varietasPembanding.map(v=>v.id)];
    $('#hasilTabelPerbandingan').html('<div class="text-center py-4"><div class="spinner-border"></div> Membandingkan...</div>');
    $.post(ROUTES.tabel, {
        id_komoditas: $('#selectKomoditas').val(),
        id_varietas: id_varietas,
        varietas_utama: $('#selectVarietasUtama').val()
    }, function(res){
        $('#hasilTabelPerbandingan').html(res);
    });
});

updateButtonState();
</script>

@endsection
