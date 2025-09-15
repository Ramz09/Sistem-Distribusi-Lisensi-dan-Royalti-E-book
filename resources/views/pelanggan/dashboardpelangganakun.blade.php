@extends('layouts.layoutdashboardpelanggan')

@section('title', 'Edit Profil Pelanggan')

@section('custom-css')
<style>
    /* Atur form readonly */
    .form-control[readonly] {
        background-color: #e9ecef; /* Warna latar yang lebih gelap */
        color: #6c757d; /* Warna teks abu-abu */
    }
    
    /* Atur layout flex untuk footer di bawah */
    html, body {
    height: 100%;
    display: flex;
    flex-direction: column;
    margin: 0;
}

.main-content {
    flex: 1;
}

footer {
    width: 100%;
    position: fixed;
    bottom: 0;
    left: 0;
}

</style>
@endsection

@section('content')
<div class="container mt-4 main-content">
    <h1 class="text-center">Edit Profil</h1>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(session('success_profile'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Sukses',
            text: '{{ session('success_profile') }}',
            showConfirmButton: false,
            timer: 3000
        });
    </script>
@endif

    <form action="{{ route('pelanggan.updateProfile') }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" class="form-control" id="username" name="username" value="{{ $pelanggan->username_pelanggan }}" readonly>
        </div>
        <div class="form-group">
            <label for="nama">Nama</label>
            <input type="text" class="form-control" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama_pelanggan) }}">
            @error('nama')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $pelanggan->email_pelanggan) }}">
            @error('email')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        <div class="form-group">
            <label for="password">Password Baru (Opsional) </label>
            <input type="password" class="form-control" id="password" name="password">
            @error('password')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
    </form>
</div>
@endsection

@section('modals')

@endsection



