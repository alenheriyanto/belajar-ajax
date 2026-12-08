<?php

namespace App\Http\Controllers;

use App\Models\Product;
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

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate($this->rules(), $this->messages());

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diubah');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus');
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
