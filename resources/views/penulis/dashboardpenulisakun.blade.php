@extends('layouts.layoutdashboardpenulis')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Edit Profil Penulis</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('penulis.updateProfile') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ $penulis->usernamepenulis }}" readonly>
            </div>

            <div class="form-group">
                <label for="nama">Nama</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ $penulis->namapenulis }}" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea class="form-control" id="alamat" name="alamat" required>{{ $penulis->alamatpenulis }}</textarea>
            </div>

            <div class="form-group">
                <label for="nomorTelepon">No. Telepon</label>
                <input type="text" class="form-control" id="nomorTelepon" name="nomorTelepon" value="{{ $penulis->noteleponpenulis }}" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" class="form-control" id="email" name="email" value="{{ $penulis->emailpenulis }}" required>
            </div>

            <div class="form-group">
                <label for="password">Password Baru (Opsional)</label>
                <input type="password" class="form-control" id="password" name="password">
            </div>


            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </form>
    </div>
</div>

@endsection

@section('modals')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(Session::has('success_profile'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Sukses',
        text: '{{ Session::get('success_profile') }}',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

@endsection