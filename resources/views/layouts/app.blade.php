<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Token CSRF untuk request AJAX (dijelaskan di Modul 5) --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Data Produk') · Toko Kita</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    @stack('head')
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('products.index') }}"><i class="bi bi-shop"></i> Toko Kita</a>
        <a class="nav-link text-white-50" href="{{ route('demo') }}">Demo AJAX</a>
    </div>
</nav>

<main class="container pb-5">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @yield('content')
</main>

{{-- jQuery: dipasang SEBELUM script lain yang memakainya --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Semua request AJAX (POST/PUT/PATCH/DELETE) otomatis membawa token CSRF
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Ubah teks menjadi aman untuk HTML (mencegah XSS): <b> ditampilkan apa adanya, tidak dijalankan
    function esc(teks) {
        return $('<div>').text(teks ?? '').html();
    }
</script>
@stack('scripts')
</body>
</html>
