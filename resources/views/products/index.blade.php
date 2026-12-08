@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Data Produk</h1>
    <button class="btn btn-primary" id="btn-tambah"><i class="bi bi-plus-lg"></i> Tambah Produk</button>
</div>

<div class="card p-3">
    <div class="input-group mb-3" style="max-width:420px">
        <span class="input-group-text"><i class="bi bi-search"></i></span>
        <input type="text" id="cari" class="form-control" placeholder="Cari nama produk..." autocomplete="off">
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

    function loadData(page = 1, search = '') {
        $.ajax({
            url: '/products/data',
            type: 'GET',
            data: { page: page, search: search },   // jadi ?page=1&search=kopi
            success: function (res) {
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
            }
        });
    }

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
                loadData(1, $('#cari').val());           // muat ulang tabel saja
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
                loadData(1, $('#cari').val());
            },
            error: function () {
                notif('Gagal menghapus', 'danger');
            }
        });
    });

    loadData();   // panggil sekali saat halaman dibuka
</script>
@endpush
