<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
body {
    font-family: 'Roboto', sans-serif;
    margin: 0;
    padding: 0;
    display: flex;
    height: 100vh;
    background-color: #f4f7f6;
}
.btn-sm {
        padding: 0.25rem 0.5rem;
        font-size: 0.875rem;
        line-height: 1.5;
        border-radius: 0.2rem;
    }
    .btn-warning {
        background-color: #ffc107;
        border: none;
    }
    .btn-danger {
        background-color: #dc3545;
        border: none;
    }
    .action-buttons {
        display: flex;
        gap: 0.5rem; /* Jarak antar tombol */
    }

.wrapper {
    display: flex;
    width: 100%;
}

.sidebar {
    width: 250px;
    background-color: #343a40;
    color: #fff;
    padding: 15px;
    position: fixed;
    height: 100%;
    overflow-y: auto;
}

.sidebar-header {
    text-align: center;
    margin-bottom: 20px;
    font-weight: 500;
    font-size: 18px;
}

.sidebar ul {
    list-style-type: none;
    padding: 0;
}

.sidebar ul li {
    padding: 10px 0;
    border-bottom: 1px solid #484e53;
}

.sidebar ul li a {
    color: #fff;
    text-decoration: none;
    display: block;
    padding: 10px;
    transition: background 0.3s;
}

.sidebar ul li a:hover {
    background-color: #495057;
}

.main-content {
    flex-grow: 1;
    margin-left: 250px;
    padding: 20px;
}

header {
    display: flex;
    justify-content: flex-end;
    padding: 10px 0;
}

.logout-btn {
    background-color: red;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 5px;
    font-weight: 500;
}

.logout-btn:hover {
    background-color: darkred;
}

.content {
    margin-top: 20px;
}

.table-header {
    display: flex;
    justify-content: flex-end;
    margin-bottom: 10px;
}

.add-btn {
    background-color: green;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    border-radius: 5px;
    font-weight: 500;
}

.add-btn:hover {
    background-color: darkgreen;
}

.table-container {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    background-color: #fff;
    border-radius: 5px;
    overflow: hidden;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

table th, table td {
    border: 1px solid #ddd;
    padding: 12px;
    text-align: left;
}

table th {
    background-color: #343a40;
    color: white;
}

table tbody tr:nth-child(even) {
    background-color: #f2f2f2;
}

.edit-btn, .delete-btn {
    background: none;
    border: none;
    cursor: pointer;
    font-size: 16px;
}

.edit-btn:hover {
    color: #007bff;
}

.delete-btn:hover {
    color: #dc3545;
}

.modal {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    overflow: auto;
    background-color: rgba(0,0,0,0.4);
}

.modal-content {
    width: 90%; /* Ganti dengan persentase yang lebih besar untuk ukuran lebih besar */
    max-width: 600px; /* Tetapkan batas maksimum lebar */
    margin: 5% auto; /* Untuk memberikan margin di sekitar modal */
    padding: 20px;
    border: 1px solid #888;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    position: relative;
}

.close {
    color: #aaa;
    float: right;
    font-size: 28px;
    font-weight: bold;
    cursor: pointer;
}

.close:hover, .close:focus {
    color: black;
}

form label {
    display: block;
    margin: 10px 0 5px;
    font-weight: 500;
}

form input {
    width: 100%;
    padding: 10px;
    margin: 5px 0 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
}

form button {
    background-color: green;
    color: white;
    border: none;
    padding: 10px 20px;
    cursor: pointer;
    width: 100%;
    border-radius: 5px;
    font-weight: 500;
}

form button:hover {
    background-color: darkgreen;
}

/* Show modal */
.modal.show {
    display: block;
}
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>Admin Dashboard</h2>
            </div>
            <ul>
                <li><a href="{{ route('admin.dashboard') }}">Penerbit</a></li>
                {{-- <li><a href="{{ route('admin.dashboardadminroyalti') }}">Persentase Royalti</a></li>
                <li><a href="#">Konfirmasi Pesanan</a></li> --}}
                
            </ul>
        </nav>
        <div class="main-content">
            <header>
                <form action="{{ route('admin.logout') }}" method="POST" class="d-inline-block">
                    @csrf
                    <button class="logout-btn" >Logout</button>
                </form>
            </header>
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    @yield('modals')

    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('show');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        // Tambahkan event listener untuk tombol close
        document.querySelectorAll('.close').forEach(button => {
            button.addEventListener('click', function() {
                const modalId = button.closest('.modal').id;
                closeModal(modalId);
            });
        });
    </script>
</body>
</html>
