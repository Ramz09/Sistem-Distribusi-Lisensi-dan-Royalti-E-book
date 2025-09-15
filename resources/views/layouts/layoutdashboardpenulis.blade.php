<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penulis Dashboard</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            background-color: #f4f7f6;
        }
        .suggestions-box {
    background-color: white;
    border: 1px solid #ddd;
    max-height: 150px;
    overflow-y: auto;
}

.suggestion-item {
    padding: 10px;
    cursor: pointer;
    border-bottom: 1px solid #ddd;
}

.suggestion-item:hover {
    background-color: #f0f0f0;
}

        .wrapper {
            display: flex;
            flex: 1;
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
            transition: width 0.3s ease;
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
            transition: margin-left 0.3s ease;
        }

        header {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            align-items: center;
        }

        .profile-box {
            background-color: #343a40;
            color: white;
            padding: 10px;
            border-radius: 50px;
            font-weight: bold;
            display: flex;
            align-items: center;
        }

        .profile-box img {
            border-radius: 50%;
            margin-right: 10px;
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

        .action-buttons {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem; /* Jarak antar tombol */
            padding: 0;
            background-color: #fff;
            height: 100%;
        }

        .action-buttons button {
            flex: 1;
            height: 50px; /* Sesuaikan tinggi tombol */
            margin: 0;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white;
            font-size: 16px;
            border-radius: 4px;
            background-color: inherit;
        }

        .action-buttons .btn-warning {
            background-color: #ffc107;
        }

        .action-buttons .btn-danger {
            background-color: #dc3545;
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
            width: 90%;
            max-width: 600px;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            background-color: #fff;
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
            box-sizing: border-box;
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

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .profile-box {
                font-size: 14px;
            }

            .logout-btn {
                padding: 8px 16px;
            }
        }

        @media (max-width: 576px) {
            .wrapper {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
                padding: 10px;
            }

            .sidebar ul li {
                text-align: center;
            }

            .table-container {
                overflow-x: auto;
            }

            .table th, .table td {
                padding: 8px;
                font-size: 14px;
            }

            .action-buttons button {
                font-size: 14px;
                height: 40px;
            }

            .profile-box, .logout-btn {
                width: 100%;
                text-align: center;
                padding: 10px;
                font-size: 16px;
            }

            .modal-content {
                width: 95%;
            }
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>Penulis Dashboard</h2>
            </div>
            <ul>
                <li><a href="{{ route('penulis.dashboardpenulis') }}">Naskah</a></li>
                <li><a href="{{ route('penulis.dashboardpenulisroyalti') }}">Royalti</a></li>
                <li><a href="{{ route('penulis.dashboardpenulisebook') }}">Daftar Ebook</a></li>
                <li><a href="{{ route('penulis.dashboardpenulisakun') }}">Konfigurasi Akun</a></li>
            </ul>
        </nav>
        <div class="main-content">
            <header>
                <div class="profile-box">
                    {{ Session::get('namapenulis') }}
                </div>
                <form action="{{ route('penulis.logout') }}" method="post" class="d-inline-block">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </header>
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    @yield('modals')

    <script>
        function deleteNaskah(id) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            if (!csrfToken) {
                console.error('CSRF token not found!');
                return;
            }

            if (confirm('Apakah Anda yakin ingin menghapus naskah ini?')) {
                fetch(`/penulis/delete-naskah/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken
                    }
                })
                .then(response => {
                    if (response.ok) {
                        location.reload(); // Reload halaman setelah sukses menghapus
                    } else {
                        alert('Gagal menghapus naskah');
                    }
                })
                .catch(error => console.error('Error:', error));
            }
        }
        function openModal(modalId) {
            document.getElementById(modalId).classList.add('show');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.remove('show');
        }

        document.querySelectorAll('.close').forEach(button => {
            button.addEventListener('click', function() {
                const modalId = button.closest('.modal').id;
                closeModal(modalId);
            });
        });
    </script>
</body>
</html>
