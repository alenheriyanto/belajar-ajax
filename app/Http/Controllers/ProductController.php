<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Models\Product;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

/**
 * CRUD produk. Diubah bertahap dari versi biasa (view/redirect) menjadi versi AJAX (JSON).
 */
class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');   // hanya kerangka halaman, tanpa data
    }

    public function data(Request $request)
    {
        $search = $request->query('search');

        $products = Product::query()
            ->when($search, fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->latest('id')
            ->paginate(8);

        return response()->json($products);   // data dikirim sebagai JSON
    }

    public function store(Request $request)
    {
        // Kalau gagal, Laravel otomatis membalas status 422 + JSON berisi errors
        $data = $request->validate($this->rules(), $this->messages());

        $product = Product::create($data);

        return response()->json([
            'message' => 'Produk berhasil ditambahkan',
            'data' => $product,
        ], 201);
    }

    // {product} di URL otomatis dicari di database (route model binding)
    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $product->update($data);

        return response()->json([
            'message' => 'Produk berhasil diubah',
            'data' => $product,
        ]);
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return response()->json(['message' => 'Produk berhasil dihapus']);
    }

    // ===== EXPORT =====
    // Keduanya ikut kata kunci pencarian (?search=...), jadi isi file sama dengan yang dicari user.

    public function exportXlsx(Request $request)
    {
        $search = (string) $request->query('search', '');

        return (new ProductsExport($search))->download('data-produk.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $search = (string) $request->query('search', '');

        $products = Product::query()
            ->when($search !== '', fn ($q) => $q->where('nama', 'like', "%{$search}%"))
            ->orderBy('id')
            ->get();

        $pdf = Pdf::loadView('exports.products-pdf', compact('products', 'search'))
            ->setPaper('a4', 'portrait')
            ->setOption('isFontSubsettingEnabled', true);   // simpan huruf yang dipakai saja -> file kecil

        return $pdf->download('data-produk.pdf');
    }

    private function rules(): array
    {
        return [
            'nama' => 'required|string|max:100',
            'harga' => 'required|integer|min:0',
            'stok' => 'required|integer|min:0',
        ];
    }

    private function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'integer' => ':attribute harus berupa angka bulat.',
            'min' => ':attribute minimal :min.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }
}
