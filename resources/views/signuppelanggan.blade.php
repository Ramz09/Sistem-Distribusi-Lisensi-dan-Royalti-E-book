<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Halaman Signup Pelanggan</title>
    <link rel="stylesheet" href="{{ asset('css/signup.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> 
</head>
<body>
    @if(Session::has('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: "{{ Session::get('success') }}",
            });
        </script>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="signup-container">
        <h2>Daftar Akun Pelanggan</h2>
        <form id="pelanggan-signup-form" action="{{ route('pelanggan.register') }}" method="POST">
            @csrf
            <div class="input-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="input-group">
                <label for="nama">Nama</label>
                <input type="text" id="nama" name="nama" required>
            </div>
            <div class="input-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <button type="submit">Daftar</button>
        </form>
    </div>

    <script>
        document.getElementById('pelanggan-signup-form').addEventListener('submit', function(event) {
            let isValid = true;
            const fields = ['username', 'password', 'nama', 'email'];
            const messages = {
                username: 'Username cannot be empty',
                password: 'Password cannot be empty',
                nama: 'Nama cannot be empty',
                email: 'Email cannot be empty'
            };

            fields.forEach(function(field) {
                const input = document.getElementById(field);
                if (!input.value) {
                    isValid = false;
                    alert(messages[field]);
                }
            });

            if (isValid) {
                
                const emailField = document.getElementById('email');
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(emailField.value)) {
                    isValid = false;
                    alert('Invalid email format');
                }
            }

            if (!isValid) {
                event.preventDefault();
            }
        });
    </script>

</body>
</html>
