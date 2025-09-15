@extends('layouts.layoutdashboardpenerbit')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Edit Profil Penerbit</h1>
</div>

<div class="card">
    <div class="card-body">
        <form action="{{ route('penerbit.updateProfile') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" class="form-control" id="username" name="username" value="{{ $penerbit->username }}" readonly>
            </div>

            <div class="form-group">
                <label for="nama_penerbit">Nama Penerbit</label>
                <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" value="{{ $penerbit->nama_penerbit }}" readonly>
            </div>

            <div class="form-group">
                <label for="alamat_penerbit">Alamat</label>
                <textarea class="form-control" id="alamat_penerbit" name="alamat_penerbit" required>{{ $penerbit->alamat_penerbit }}</textarea>
            </div>

            <div class="form-group">
                <label for="no_telepon_penerbit">No. Telepon</label>
                <input type="text" class="form-control" id="no_telepon_penerbit" name="no_telepon_penerbit" value="{{ $penerbit->no_telepon_penerbit }}" required>
            </div>

            <div class="form-group">
                <label for="email_penerbit">Email</label>
                <input type="email" class="form-control" id="email_penerbit" name="email_penerbit" value="{{ $penerbit->email_penerbit }}" required>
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

@if(Session::has('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Sukses',
        text: '{{ Session::get('success') }}',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

@endsection
