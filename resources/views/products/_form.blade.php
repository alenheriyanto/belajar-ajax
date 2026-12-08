@csrf
<div class="mb-3">
    <label class="form-label" for="nama">Nama</label>
    <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $product->nama ?? '') }}">
    @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="harga">Harga (Rp)</label>
    <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga', $product->harga ?? '') }}">
    @error('harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<div class="mb-3">
    <label class="form-label" for="stok">Stok</label>
    <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok', $product->stok ?? '') }}">
    @error('stok') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
<a href="{{ route('products.index') }}" class="btn btn-light">Batal</a>
<button class="btn btn-primary">Simpan</button>
