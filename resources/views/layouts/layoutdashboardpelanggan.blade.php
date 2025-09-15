<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Ebooks Store Pelanggan')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    {{-- <link href="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/css/splide.min.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" rel="stylesheet"> --}}

    @yield('custom-css')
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
    padding: 5px 10px; /* Adjust padding to avoid button stretching */
    height: 40px; /* Set a fixed height to avoid vertical stretching */
    display: flex;
    align-items: center;
    justify-content: center;
    
}


.navbar .btn-outline-dark i {
    width: 20px;
    height: 20px;
    margin-right: 5px; /* Space between icon and text */
    display: inline-block;
    vertical-align: middle;
}

.navbar .btn-outline-dark,
.navbar .nav-link {
    line-height: 1; /* Aligns text in navbar items */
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
    font-size: 1.25rem; /* Slightly smaller font size */
    margin: 0;
    font-weight: 700;
}

    </style>
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border border-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Ebooks Store</a>
            <button class="navbar-toggler border border-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.dashboardpelanggan')}}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.dashboardpelangganlengkap')}}">Shop</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.lisensi') }}">Lisensi</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('pelanggan.transaksi') }}">Transaksi</a>
                    </li>
                </ul>
                {{-- <form class="d-flex">
                    <input class="form-control me-2 border border-dark" type="search" placeholder="Search for products..." aria-label="Search">
                    <button class="btn btn-outline-dark" type="submit">Search</button>
                </form> --}}
                <div class="d-flex ms-3">
                    {{-- <a href="#" class="btn btn-outline-dark me-2"><i class="fas fa-shopping-cart"></i> Cart</a> --}}
                    @if(Session::has('pelanggan'))
                    <a href="{{ route('pelanggan.dashboardpelangganakun') }}" class="btn btn-outline-dark ms-2"><i class="fas fa-user" style="margin-right: 5px"></i> {{ Session::get('pelanggan')->nama_pelanggan }}</a>
                    <form action="{{ route('pelanggan.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-dark ms-2">Logout</button>
                    </form>
                @else
                    <a href="{{ route('loginpelanggan') }}" class="btn btn-outline-dark ms-2"><i class="fas fa-user"></i> Account</a>
                @endif
                </div>
            </div>
        </div>
    </nav>
    

    <!-- Main Content -->
    <div class="main-content">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-white py-2">
        <div class="container text-center">
            <h1 class="mb-0">Sistem Distribusi Lisensi Dan Royalti</h1>
        </div>
    </footer>

    <!-- Scripts -->
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.bundle.min.js"></script> --}}
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide@3.6.9/dist/js/splide.min.js"></script>
    <script src="script.js"></script>
</body>
</html>
