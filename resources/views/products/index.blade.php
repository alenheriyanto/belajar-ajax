@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Data Produk</h1>
    <div class="d-flex gap-2">
        <div class="dropdown">
            <button class="btn btn-outline-success dropdown-toggle" data-bs-toggle="dropdown" id="btn-export">
                <i class="bi bi-download"></i> Export
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
                <li><h6 class="dropdown-header">Cara 1: link biasa</h6></li>
                <li><a class="dropdown-item btn-export-link" href="#" data-format="xlsx"><i class="bi bi-file-earmark-excel text-success"></i> Excel (.xlsx)</a></li>
                <li><a class="dropdown-item btn-export-link" href="#" data-format="pdf"><i class="bi bi-file-earmark-pdf text-danger"></i> PDF</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><h6 class="dropdown-header">Cara 2: AJAX (Blob)</h6></li>
                <li><a class="dropdown-item btn-export-ajax" href="#" data-format="xlsx"><i class="bi bi-file-earmark-excel text-success"></i> Excel (.xlsx)</a></li>
                <li><a class="dropdown-item btn-export-ajax" href="#" data-format="pdf"><i class="bi bi-file-earmark-pdf text-danger"></i> PDF</a></li>
            </ul>
        </div>
        <button class="btn btn-primary" id="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
    </div>
</div>

<div class="card p-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="input-group" style="max-width:420px">
            <span class="input-group-text"><i class="bi bi-search"></i></span>
            <input type="text" id="cari" class="form-control" placeholder="Cari nama produk..." autocomplete="off">
        </div>
        <small class="text-muted" id="info-data"></small>
    </div>

    <table class="table table-hover align-middle" id="tabel-produk">
        <thead class="table-light">
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th class="text-end">Harga</th>
                <th class="text-center">Stok</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr><td colspan="5" class="text-center text-muted py-4">Memuat data...</td></tr>
        </tbody>
    </table>

    <nav><ul class="pagination pagination-sm justify-content-center mb-0" id="pagination"></ul></nav>
</div>

{{-- ===== Modal tambah / edit produk ===== --}}
<div class="modal fade" id="modalProduk" tabindex="-1">
    <div class="modal-dialog">
        <form class="modal-content" id="form-produk" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="judul-modal">Tambah Produk</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id">  {{-- kosong = tambah, terisi = edit --}}
                <div class="mb-3">
                    <label class="form-label" for="nama">Nama</label>
                    <input type="text" class="form-control" id="nama" name="nama">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="harga">Harga (Rp)</label>
                    <input type="number" class="form-control" id="harga" name="harga">
                    <div class="invalid-feedback"></div>
                </div>
                <div class="mb-0">
                    <label class="form-label" for="stok">Stok</label>
                    <input type="number" class="form-control" id="stok" name="stok">
                    <div class="invalid-feedback"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btn-simpan">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const modal = new bootstrap.Modal('#modalProduk');
    let daftar = {};   // data produk di halaman ini, dicari pakai id
    let halaman = 1;   // halaman yang sedang tampil

    function loadData(page = 1, search = '') {
        halaman = page;

        $.ajax({
            url: '/products/data',
            type: 'GET',
            data: { page: page, search: search },   // jadi ?page=1&search=kopi
            success: function (res) {
                // halaman jadi kosong (misal setelah hapus data terakhir)? mundur satu halaman
                if (res.data.length === 0 && page > 1) {
                    return loadData(page - 1, search);
                }

                daftar = {};
                let rows = '';

                res.data.forEach(function (p) {
                    daftar[p.id] = p;
                    rows += `<tr>
                        <td class="text-muted">${p.id}</td>
                        <td>${esc(p.nama)}</td>
                        <td class="text-end">${rupiah(p.harga)}</td>
                        <td class="text-center">${p.stok}</td>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${p.id}"><i class="bi bi-pencil"></i> Edit</button>
                            <button class="btn btn-sm btn-outline-danger btn-hapus" data-id="${p.id}"><i class="bi bi-trash"></i></button>
                        </td>
                    </tr>`;
                });

                if (rows === '') {
                    rows = '<tr><td colspan="5" class="text-center text-muted py-4">Data tidak ditemukan</td></tr>';
                }

                $('#tabel-produk tbody').html(rows);
                $('#info-data').text(res.total ? `Menampilkan ${res.from}–${res.to} dari ${res.total} produk` : '');
                renderPagination(res);
            }
        });
    }

    // ===== PAGINATION =====
    // Laravel paginate() sudah mengirim current_page dan last_page di JSON
    function renderPagination(res) {
        let html = '';

        for (let i = 1; i <= res.last_page; i++) {
            const aktif = i === res.current_page ? 'active' : '';
            html += `<li class="page-item ${aktif}">
                <a class="page-link" href="#" data-page="${i}">${i}</a>
            </li>`;
        }

        $('#pagination').html(res.last_page > 1 ? html : '');
    }

    // link halaman juga dibuat oleh AJAX -> event delegation
    $(document).on('click', '#pagination a', function (e) {
        e.preventDefault();
        loadData($(this).data('page'), $('#cari').val());
    });

    // ===== LIVE SEARCH (debounce) =====
    let timer;

    $('#cari').on('keyup', function () {
        clearTimeout(timer);                 // batalkan hitungan sebelumnya
        const kata = $(this).val();

        // kirim request 400 ms SETELAH user berhenti mengetik
        timer = setTimeout(function () {
            loadData(1, kata);
        }, 400);
    });

    // ===== TAMBAH (POST) & EDIT (PUT) =====
    function resetForm() {
        $('#form-produk')[0].reset();
        $('#id').val('');
        $('.is-invalid').removeClass('is-invalid');
    }

    $('#btn-tambah').on('click', function () {
        resetForm();
        $('#judul-modal').text('Tambah Produk');
        modal.show();
    });

    // Tombol .btn-edit dibuat oleh AJAX SETELAH halaman dimuat,
    // jadi event dipasang di document lalu disaring ke '.btn-edit' (event delegation)
    $(document).on('click', '.btn-edit', function () {
        const p = daftar[$(this).data('id')];

        resetForm();
        $('#judul-modal').text('Edit Produk');
        $('#id').val(p.id);
        $('#nama').val(p.nama);
        $('#harga').val(p.harga);
        $('#stok').val(p.stok);
        modal.show();
    });

    $('#form-produk').on('submit', function (e) {
        e.preventDefault();
        $('.is-invalid').removeClass('is-invalid');      // bersihkan error lama

        // ada id -> PUT (ubah), kosong -> POST (tambah)
        const id = $('#id').val();

        $.ajax({
            url: id ? `/products/${id}` : '/products',
            type: id ? 'PUT' : 'POST',
            data: $(this).serialize(),                   // nama=...&harga=...&stok=...
            success: function (res) {
                modal.hide();
                notif(res.message);
                loadData(id ? halaman : 1, $('#cari').val());   // edit: tetap di halaman ini, tambah: ke halaman 1
            },
            error: function (xhr) {
                if (xhr.status === 422) {                // error validasi
                    $.each(xhr.responseJSON.errors, function (field, pesan) {
                        $(`[name="${field}"]`).addClass('is-invalid')
                            .next('.invalid-feedback').text(pesan[0]);
                    });
                } else {
                    notif('Terjadi kesalahan di server', 'danger');
                }
            }
        });
    });

    // ===== HAPUS (DELETE) =====
    $(document).on('click', '.btn-hapus', function () {
        const id = $(this).data('id');

        if (!confirm(`Yakin hapus "${daftar[id].nama}"?`)) return;

        $.ajax({
            url: `/products/${id}`,
            type: 'DELETE',
            success: function (res) {
                notif(res.message);
                loadData(halaman, $('#cari').val());
            },
            error: function () {
                notif('Gagal menghapus', 'danger');
            }
        });
    });

    // ===== EXPORT XLSX / PDF =====
    // Cara 1: link biasa (paling sederhana)
    $('.btn-export-link').on('click', function (e) {
        e.preventDefault();
        const format = $(this).data('format');                 // 'xlsx' atau 'pdf'
        const query = $.param({ search: $('#cari').val() });   // search=kopi

        // Server membalas "Content-Disposition: attachment", jadi browser
        // langsung mengunduh file dan halaman TIDAK berpindah.
        window.location.href = `/products/export/${format}?${query}`;
    });

    // Cara 2: AJAX + Blob (bisa ada loading & penanganan error)
    $('.btn-export-ajax').on('click', function (e) {
        e.preventDefault();
        const format = $(this).data('format');
        bootstrap.Dropdown.getOrCreateInstance('#btn-export').hide();   // tutup menu dulu
        const tombol = $('#btn-export').prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Membuat file...');

        $.ajax({
            url: `/products/export/${format}`,
            type: 'GET',
            data: { search: $('#cari').val() },
            xhrFields: { responseType: 'blob' },   // PENTING: terima sebagai file (biner), bukan teks
            success: function (blob, status, xhr) {
                // nama file dari header Content-Disposition
                const header = xhr.getResponseHeader('Content-Disposition') || '';
                const cocok = header.match(/filename="?([^";]+)"?/);
                const namaFile = cocok ? cocok[1] : `data-produk.${format}`;

                // buat link sementara ke Blob, klik, lalu buang
                const url = URL.createObjectURL(blob);
                const link = $('<a>').attr({ href: url, download: namaFile }).appendTo('body');
                link[0].click();
                link.remove();
                URL.revokeObjectURL(url);

                notif(`File ${namaFile} berhasil dibuat`);
            },
            error: function (xhr) {
                notif('Gagal membuat file (' + xhr.status + ')', 'danger');
            },
            complete: function () {
                tombol.prop('disabled', false).html('<i class="bi bi-download"></i> Export');
            }
        });
    });

    loadData();   // panggil sekali saat halaman dibuka
</script>
@endpush
