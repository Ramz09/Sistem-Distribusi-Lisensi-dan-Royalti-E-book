<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Pembaca</title>
    <link rel="stylesheet" href="{{ asset('css/Login.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>


@if(Session::has('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ Session::get('success') }}",
            backdrop: false, 
        });
    </script>
@endif


@if(Session::has('success'))
<script>
    document.addEventListener("DOMContentLoaded", function() {
        Swal.fire({
            icon: 'success',
            title: 'Success!',
            text: "{{ Session::get('success') }}",
            backdrop: false, 
        });
    });
</script>
@endif

@if($errors->any())
<script>
     document.addEventListener("DOMContentLoaded", function() {
    Swal.fire({
        icon: 'error',
        title: 'Login Error',
        text: "{{ $errors->first() }}",
        backdrop: false, 
        });
    });
</script>
@endif

<div class="login-container">
    <h2>Login Pembaca</h2>
    <form method="post" action="{{ route('pembaca.login') }}">
        @csrf
        <div class="input-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required>
        </div>
        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required>
        </div>
        <button type="submit">Login</button>
    </form>
    <p class="signup-text">Belum Punya Akun? <a href="{{ url('signuppembaca') }}" class="signup-link">Daftar Baru</a></p>
</div>

</body>
</html>

