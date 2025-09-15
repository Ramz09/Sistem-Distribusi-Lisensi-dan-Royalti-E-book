
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>

    <!-- Vite assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Bootstrap CSS CDN -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0-alpha1/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* Custom CSS */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
        }

        .container-fluid {
            display: flex;
            min-height: 100vh;
            padding: 0;
        }

        .sidebar {
            background-color: #343a40;
            padding: 20px;
            width: 200px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .sidebar h5 {
            color: white;
            text-align: center;
        }

        .sidebar .nav-link {
            color: white;
            text-decoration: none;
            padding: 10px 0;
        }

        .sidebar .nav-link.active {
            background-color: #495057;
            border-radius: 5px;
        }

        .sidebar .nav-link:hover {
            background-color: #495057;
        }

        .content {
            margin-left: 200px;
            padding: 20px;
            width: calc(100% - 200px);
            background-color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: static;
                height: auto;
                width: 100%;
            }
            .content {
                margin-left: 0;
                width: 100%;
            }
        }

        /* Table Styles */
        .table-responsive {
            margin-top: 20px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
        }

        .table thead th {
            background-color: #007bff;
            color: white;
            border: none;
        }

        .table tbody tr {
            transition: background-color 0.2s;
        }

        .table tbody tr:hover {
            background-color: #f1f1f1;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        /* Button Styles */
        .btn-success {
            background-color: #28a745;
            border: none;
            border-radius: 5px;
        }

        .btn-success:hover {
            background-color: #218838;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            border-radius: 5px;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            border-radius: 5px;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 8px;
        }

        .modal-header {
            border-bottom: none;
        }

        .modal-footer {
            border-top: none;
        }

        .btn-close {
            outline: none;
            border: none;
            background: transparent;
        }
    </style>
</head>
<body>
    <div class="container-fluid d-flex p-0">
        <nav class="sidebar">
            <div class="sidebar-sticky">
                <h5 class="text-white text-center mt-3 mb-4">Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item">
                        <a class="nav-link active" href="#">Penerbit</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">Konfirmasi Transaksi</a>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="content flex-grow-1 p-4">
            @yield('content')
        </main>
    </div>

    <!-- Include Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0-alpha1/js/bootstrap.bundle.min.js"></script>
    <!-- Include Vite JavaScript -->
    @vite('resources/js/app.js')

    <!-- Yield scripts section for page-specific JS -->
    @yield('scripts')
</body>
</html>
