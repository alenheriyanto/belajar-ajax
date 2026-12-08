@extends('layouts.app')

@section('title', 'Edit Produk')

@section('content')
<div class="card p-4 mx-auto" style="max-width:520px">
    <h1 class="h4 fw-bold mb-3">Edit Produk</h1>
    <form action="{{ route('products.update', $product) }}" method="POST">
        @method('PUT')
        @include('products._form')
    </form>
</div>
@endsection
