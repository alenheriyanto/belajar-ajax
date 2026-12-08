<?php

namespace App\Exports;

use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromQuery, WithHeadings, WithMapping, ShouldAutoSize
{
    use Exportable;

    public function __construct(private string $search = '') {}

    // Sumber data: ikut kata kunci pencarian
    public function query(): Builder
    {
        return Product::query()
            ->when($this->search !== '', fn ($q) => $q->where('nama', 'like', "%{$this->search}%"))
            ->orderBy('id');
    }

    // Baris pertama = judul kolom
    public function headings(): array
    {
        return ['ID', 'Nama Produk', 'Harga', 'Stok', 'Total Nilai'];
    }

    // Isi setiap baris ($row = satu Product)
    public function map(mixed $row): array
    {
        return [$row->id, $row->nama, $row->harga, $row->stok, $row->harga * $row->stok];
    }
}
