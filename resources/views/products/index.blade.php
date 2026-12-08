@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 fw-bold mb-0">Data Produk</h1>
    <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<div class="card p-3">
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
            @forelse ($products as $p)
                <tr>
                    <td class="text-muted">{{ $p->id }}</td>
                    <td>{{ $p->nama }}</td>
                    <td class="text-end">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="text-center">{{ $p->stok }}</td>
                    <td class="text-end">
                        <a href="{{ route('products.edit', $p) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i> Edit</a>
                        <form action="{{ route('products.destroy', $p) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $products->links() }}
</div>
@endsection
