<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Luxurious Marketplace')</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
        <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/css/splide.min.css" rel="stylesheet">
        <style>
          body {
        font-family: 'Poppins', sans-serif;
        background-color: #f8f9fa;
    }
    
    .navbar {
        background-color: #fff; /* White background for navbar */
        border-bottom: 2px solid #000; /* Black border at the bottom */
    }
    
    .navbar .navbar-brand,
    .navbar .nav-link,
    .navbar .form-control,
    .navbar .btn {
        color: #white; /* Black text color */
    }
    
    .navbar .navbar-toggler {
        border: 2px solid #white; /* Black border for navbar toggler */
    }
    
    .navbar .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='currentColor'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M4 6h16M4 12h16m-7 6h7'/%3E%3C/svg%3E");
    }
    
    .navbar .form-control,
    .navbar .btn-outline-dark {
        border: 2px solid #000; /* Black border for form control and buttons */
    }
    
    .navbar .btn-outline-dark {
        color: #white;
    }
    
    .hero-section {
        background-color: #343a40; /* Dark gray background */
        color: #fff;
        text-align: center;
        padding: 100px 20px;
    }
    
    .btn-detail {
        background-color: #fff;
        color: #000;
        border: 2px solid #000;
    }
    
    .btn-detail:hover {
        background-color: #f8f9fa;
        color: #000;
        border: 2px solid #000;
    }
    
    .offer-card img {
        height: 200px;
        object-fit: cover;
    }
    
    .offer-card .card-title {
        font-size: 1.25rem;
    }
    
    .product-card {
        transition: transform 0.3s ease-in-out;
    }
    
    .product-card:hover {
        transform: scale(1.05);
    }
    
    .product-card .card-title {
        font-size: 1.25rem;
    }
    
    footer {
        background-color: #343a40;
        color: #fff;
        padding: 10px 0;
        text-align: center;
    }
    
    footer h1 {
        font-size: 1.25rem; 
        margin: 0;
        font-weight: 700;
    }
    
        </style>
    </head>
    <body>
    
        
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white border border-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand">Ebook Store</a>
        <button class="navbar-toggler border border-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link active" aria-current="page" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" aria-current="page" href="#">Shop</a>
                </li>
            </ul>
            <div class="d-flex ms-auto">
                <a href="#" class="btn btn-outline-dark"><i class="fas fa-user"></i> Akun</a>
            </div>
        </div>
    </div>
</nav>

    
        <!-- Hero Section -->
    <div class="hero-section bg-dark text-white text-center d-flex align-items-center justify-content-center" style="height: 500px;">
        <div>
            <h1 class="display-3">Ebooks Store</h1>
            <p class="lead">Cari Ebook Yang Kamu Mau Di Sini!</p>
            <a href="#" class="btn btn-light btn-lg btn-detail">Belanja Sekarang</a>
        </div>
    </div>


    <section class="container my-5">
        <h2 class="text-center mb-4">Preview Ebook</h2>
        <div class="row g-4">
            @foreach($ebooks as $ebook)
            <div class="col-lg-3 col-md-6">
                <div class="card offer-card text-center">
                    <img src="{{ asset('storage/' . $ebook->cover) }}" class="card-img-top" alt="{{ $ebook->judul }}" style="height: 200px; object-fit: cover; padding: 10px;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $ebook->judul }}</h5>
                        <p class="card-text">Harga Mulai: Rp. {{ number_format($ebook->harga_1_bulan, 0, ',', '.') }}</p>
                        <a href="#" class="btn btn-light btn-detail">Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    
        <!-- Footer -->
        <footer class="bg-dark text-white py-2">
            <div class="container text-center">
                <h1 class="mb-0">Sistem Distribusi Lisensi Dan Royalti</h1>
            </div>
        </footer>
    
        <!-- Scripts -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/js/splide.min.js"></script>
        <script src="script.js"></script>
    </body>
    </html>

