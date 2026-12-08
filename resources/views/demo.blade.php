@extends('layouts.app')

@section('title', 'Demo AJAX')

@push('head')
<style>
    #hasil-ajax:empty { display: none; }   /* kotak hasil disembunyikan selama masih kosong */
</style>
@endpush

@section('content')
<h1 class="h3 fw-bold">Form biasa vs Form AJAX</h1>
<p class="text-muted">Halaman dimuat pukul <strong>{{ $jam }}</strong>. Form biasa membuat jam ini berubah (reload), form AJAX tidak.</p>

<div class="row g-3">
    <div class="col-md-6">
        <!-- Form biasa: browser pindah halaman (reload) -->
        <form action="/demo/sapa" method="POST" class="card p-3 h-100">
            @csrf
            <label class="form-label fw-semibold" for="nama-normal">Form biasa</label>
            <input name="nama" id="nama-normal" class="form-control mb-2" placeholder="Nama kamu">
            <button type="submit" class="btn btn-secondary">Kirim (reload)</button>
            @if (session('sapa'))
                <div class="alert alert-secondary mt-2 mb-0">{{ session('sapa') }}</div>
            @endif
        </form>
    </div>
    <div class="col-md-6">
        <form id="form-ajax" class="card p-3 h-100">
            <label class="form-label fw-semibold" for="nama-ajax">Form AJAX</label>
            <input id="nama-ajax" class="form-control mb-2" placeholder="Nama kamu">
            <button type="submit" class="btn btn-primary">Kirim (tanpa reload)</button>
            <div id="hasil-ajax" class="alert alert-success mt-2 mb-0"></div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#form-ajax').on('submit', function (e) {
        e.preventDefault();          // 1. cegah form reload halaman

        $.ajax({                     // 2. kirim request di belakang layar
            url: '/demo/sapa-ajax',
            type: 'POST',
            data: { nama: $('#nama-ajax').val() },
            success: function (res) {        // 3. server balas JSON
                $('#hasil-ajax').text(res.pesan);   // 4. update sebagian halaman
            }
        });
    });
</script>
@endpush
