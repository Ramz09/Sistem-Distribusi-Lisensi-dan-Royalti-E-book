@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline-block">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>
</div>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard Admin</h1>
    <button class="btn btn-success" id="addButton">Tambah Penerbit</button>
</div>

<h2>List Penerbit</h2>
<div class="table-responsive">
    <table class="table table-striped table-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Nama Penerbit</th>
                <th>Alamat Penerbit</th>
                <th>No Telepon Penerbit</th>
                <th>Password</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penerbits as $penerbit)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $penerbit->nama_penerbit }}</td>
                <td>{{ $penerbit->alamat_penerbit }}</td>
                <td>{{ $penerbit->no_telepon_penerbit }}</td>
                <td>********</td>
                <td>
                    <button class="btn btn-sm btn-primary editButton" data-id="{{ $penerbit->id }}">
                        <i class="fas fa-pencil-alt"></i>
                    </button>
                    <form action="{{ route('admin.publisher.delete', $penerbit->id) }}" method="POST" class="d-inline-block">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i></button>
                    </form>
                </td>
            </tr>
            <div class="modal fade" id="editPublisherModal{{ $penerbit->id }}" tabindex="-1" aria-labelledby="editPublisherModalLabel{{ $penerbit->id }}" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="editPublisherModalLabel{{ $penerbit->id }}">Edit Penerbit</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <form method="POST" action="{{ route('admin.publisher.edit', $penerbit->id) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="editNamaPenerbit{{ $penerbit->id }}" class="form-label">Nama Penerbit</label>
                                    <input type="text" class="form-control" id="editNamaPenerbit{{ $penerbit->id }}" name="nama_penerbit" value="{{ $penerbit->nama_penerbit }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editAlamatPenerbit{{ $penerbit->id }}" class="form-label">Alamat Penerbit</label>
                                    <input type="text" class="form-control" id="editAlamatPenerbit{{ $penerbit->id }}" name="alamat_penerbit" value="{{ $penerbit->alamat_penerbit }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editNoTeleponPenerbit{{ $penerbit->id }}" class="form-label">No Telepon Penerbit</label>
                                    <input type="text" class="form-control" id="editNoTeleponPenerbit{{ $penerbit->id }}" name="no_telepon_penerbit" value="{{ $penerbit->no_telepon_penerbit }}" required>
                                </div>
                                <div class="mb-3">
                                    <label for="editPasswordPenerbit{{ $penerbit->id }}" class="form-label">Password (Leave blank to keep current password)</label>
                                    <input type="password" class="form-control" id="editPasswordPenerbit{{ $penerbit->id }}" name="password_penerbit">
                                </div>
                                <button type="submit" class="btn btn-primary">Update</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Modal for Adding Publisher -->
<div class="modal fade" id="addPublisherModal" tabindex="-1" aria-labelledby="addPublisherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addPublisherModalLabel">Tambah Penerbit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('admin.publisher.add') }}">
                    @csrf
                    <div class="mb-3">
                        <label for="namaPenerbit" class="form-label">Nama Penerbit</label>
                        <input type="text" class="form-control" id="namaPenerbit" name="nama_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="alamatPenerbit" class="form-label">Alamat Penerbit</label>
                        <input type="text" class="form-control" id="alamatPenerbit" name="alamat_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="noTeleponPenerbit" class="form-label">No Telepon Penerbit</label>
                        <input type="text" class="form-control" id="noTeleponPenerbit" name="no_telepon_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="passwordPenerbit" class="form-label">Password</label>
                        <input type="password" class="form-control" id="passwordPenerbit" name="password_penerbit" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal for Editing Publisher -->
{{-- <div class="modal fade" id="editPublisherModal" tabindex="-1" aria-labelledby="editPublisherModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editPublisherModalLabel">Edit Penerbit</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editPublisherForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="editNamaPenerbit" class="form-label">Nama Penerbit</label>
                        <input type="text" class="form-control" id="editNamaPenerbit" name="nama_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="editAlamatPenerbit" class="form-label">Alamat Penerbit</label>
                        <input type="text" class="form-control" id="editAlamatPenerbit" name="alamat_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="editNoTeleponPenerbit" class="form-label">No Telepon Penerbit</label>
                        <input type="text" class="form-control" id="editNoTeleponPenerbit" name="no_telepon_penerbit" required>
                    </div>
                    <div class="mb-3">
                        <label for="editPasswordPenerbit" class="form-label">Password (Leave blank to keep current password)</label>
                        <input type="password" class="form-control" id="editPasswordPenerbit" name="password_penerbit">
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div> --}}

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var addButton = document.getElementById('addButton');
    var addPublisherModal = new bootstrap.Modal(document.getElementById('addPublisherModal'));
    var editPublisherModal = new bootstrap.Modal(document.getElementById('editPublisherModal'));
    var editPublisherForm = document.getElementById('editPublisherForm');
    var editButtons = document.querySelectorAll('.editButton');


    addButton.addEventListener('click', function () {
        addPublisherModal.show();
    });


    editButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            var id = this.getAttribute('data-id');
            var row = this.closest('tr');
            var nama = row.cells[1].innerText;
            var alamat = row.cells[2].innerText;
            var noTelepon = row.cells[3].innerText;

            editPublisherForm.action = '/admin/publisher/edit/' + id;
            document.getElementById('editNamaPenerbit').value = nama;
            document.getElementById('editAlamatPenerbit').value = alamat;
            document.getElementById('editNoTeleponPenerbit').value = noTelepon;


            document.getElementById('editPasswordPenerbit').value = '';

            editPublisherModal.show();
        });
    });
});
</script>
@endsection
