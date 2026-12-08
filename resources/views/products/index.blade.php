@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Data Produk</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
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
@endsection

@push('scripts')
<script>
    const rupiah = n => 'Rp ' + Number(n).toLocaleString('id-ID');
    const token = $('meta[name="csrf-token"]').attr('content');

    function loadData(page = 1, search = '') {
        $.ajax({
            url: '/products/data',
            type: 'GET',
            data: { page: page, search: search },   // jadi ?page=1&search=kopi
            success: function (res) {
                let rows = '';

                res.data.forEach(function (p) {
                    // Tombol Edit & Hapus masih versi biasa (pindah halaman / form).
                    // Diganti AJAX di modul 6 dan 7.
                    rows += `<tr>
                        <td class="text-muted">${p.id}</td>
                        <td>${esc(p.nama)}</td>
                        <td class="text-end">${rupiah(p.harga)}</td>
                        <td class="text-center">${p.stok}</td>
                        <td class="text-end">
                            <a href="/products/${p.id}/edit" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                            <form action="/products/${p.id}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                                <input type="hidden" name="_token" value="${token}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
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

    loadData();   // panggil sekali saat halaman dibuka
</script>
@endpush
