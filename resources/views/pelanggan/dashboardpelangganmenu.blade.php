@extends('layouts.layoutdashboardpelanggan')

@section('content')
<style>
    /* Adjust the margin for the sort dropdown */
    #sortOptions {
        margin-right: 25px;
        width: 200px; /* Perbesar ukuran width dropdown */
    }

    /* Align the search and sort bar properly */
    #searchForm {
        margin-bottom: 20px;
    }

    .d-flex.justify-content-end {
        margin-bottom: 20px;
    }

    /* Add spacing between cards */
    .ebook-item {
        margin-bottom: 20px;
    }

    /* Ensure the footer sticks to the bottom */
    body {
        min-height: 100vh;
        display: flex;
        flex-direction: column;
    }

    .main-content {
        flex-grow: 1;
    }

    footer {
        background-color: #343a40;
        color: #fff;
        padding: 10px 0;
        text-align: center;
        position: relative;
        bottom: 0;
        width: 100%;
        height: 50px;
    }

    footer h1 {
        font-size: 1.3rem;
        margin: 0;
        font-weight: 700;
    }
</style>

<!-- Hero Section -->
<div class="container mt-4">
    <div class="row">
        <!-- Search and Sort Controls -->
        <div class="col-md-12">
            <form class="d-flex mb-4" id="searchForm" method="GET" action="{{ route('pelanggan.dashboardpelangganlengkap') }}">
                <input id="searchInput" name="search" class="form-control me-2" type="search" placeholder="Cari Ebook..." aria-label="Search" value="{{ request()->get('search') }}">
                <button class="btn btn-outline-dark" type="submit">Search</button>
            </form>

            <div class="d-flex justify-content-end">
                <form method="GET" action="{{ route('pelanggan.dashboardpelangganlengkap') }}">
                    <input type="hidden" name="search" value="{{ request()->get('search') }}">
                    <select class="form-select" id="sortOptions" name="sort" onchange="this.form.submit()">
                        <option value="default">Sort by</option>
                        <option value="name-asc" {{ request()->get('sort') == 'name-asc' ? 'selected' : '' }}>Name: A-Z</option>
                        <option value="name-desc" {{ request()->get('sort') == 'name-desc' ? 'selected' : '' }}>Name: Z-A</option>
                        <option value="price-asc" {{ request()->get('sort') == 'price-asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price-desc" {{ request()->get('sort') == 'price-desc' ? 'selected' : '' }}>Price: High to Low</option>
                    </select>
                </form>
            </div>
        </div>

        <!-- Ebooks List -->
        <div class="row" id="ebookList">
            @foreach($ebooks as $ebook)
                <div class="col-lg-3 col-md-6 ebook-item">
                    <div class="card offer-card text-center">
                        <img src="{{ asset('storage/' . $ebook->cover) }}" class="card-img-top" alt="eBook Cover" style="height: 300px; object-fit: contain; padding: 10px;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $ebook->judul }}</h5>
                            <p class="card-text">Harga Mulai: Rp. {{ number_format($ebook->harga_1_bulan, 0, ',', '.') }}</p>
                            <a href="{{ route('ebook.detail', $ebook->id) }}" class="btn btn-light btn-detail">Detail</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
