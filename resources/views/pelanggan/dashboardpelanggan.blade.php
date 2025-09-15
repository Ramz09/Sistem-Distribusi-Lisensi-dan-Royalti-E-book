@extends('layouts.layoutdashboardpelanggan')
@section('custom-css')
<style>
/* footer {
    position: fixed;
    bottom: 0;
    width: 100%;
} */
</style>

@endsection
@section('content')
    <!-- Hero Section -->
    <div class="hero-section bg-dark text-white text-center d-flex align-items-center justify-content-center" style="height: 500px;">
        <div>
            <h1 class="display-3">Ebooks Store</h1>
            <p class="lead">Cari Ebook Yang Kamu Mau Di Sini!</p>
            <a href="{{ route ('pelanggan.dashboardpelangganlengkap') }}" class="btn btn-light btn-lg btn-detail">Belanja Sekarang</a>
        </div>
    </div>

    <section class="container my-5">
        <h2 class="text-center mb-4">Preview Ebook</h2>
        <div class="row g-4">
            @foreach($ebooks as $ebook)
            <div class="col-lg-3 col-md-6">
                <div class="card offer-card text-center" style="width: 100%">
                    <img src="{{ asset('storage/' . $ebook->cover) }}" class="card-img-top" alt="{{ $ebook->judul }}" style="height: 300px; object-fit: contain; padding: 10px;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $ebook->judul }}</h5>
                        <p class="card-text">Harga Mulai: Rp. {{ number_format($ebook->harga_1_bulan, 0, ',', '.') }}</p>
                        <a href="{{ route('ebook.detail', $ebook->id) }}" class="btn btn-light btn-detail">Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

   
@endsection
