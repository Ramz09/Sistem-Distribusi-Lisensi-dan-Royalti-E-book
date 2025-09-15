@extends('layouts.layoutdashboard')

@section('content')


<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Penerbit</h1>
    <button class="btn btn-success" onclick="openModal('addModal')">Tambah Penerbit</button>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Username Penerbit</th>
                        <th>Nama Penerbit</th>
                        <th>Alamat Penerbit</th>
                        <th>No Telepon Penerbit</th>
                        <th>Email Penerbit</th>
                        <th>Password Penerbit</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($penerbits as $index => $penerbit)
                    <tr>
                        <td>{{ $loop->iteration + ($penerbits->currentPage() - 1) * $penerbits->perPage() }}</td>
                        <td>{{ $penerbit->username }}</td>
                        <td>{{ $penerbit->nama_penerbit }}</td>
                        <td>{{ $penerbit->alamat_penerbit }}</td>
                        <td>{{ $penerbit->no_telepon_penerbit }}</td>
                        <td>{{ $penerbit->email_penerbit }}</td>
                        <td>{{ $penerbit->password_penerbit }}</td>
                        <td class="action-buttons">
                            <button class="btn btn-warning btn-sm" onclick="openEditModal({{ $penerbit->id }})">✏️</button>
                            <form action="{{ route('admin.publisher.delete', $penerbit->id) }}" method="POST" style="display:inline; " onsubmit="return confirm('Apakah Anda yakin ingin menghapus penerbit ini?');">
                                @csrf
                                <button class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination Controls -->
<div class="d-flex justify-content-center">
    {{ $penerbits->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>

<!-- Modal Tambah Penerbit -->
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Penerbit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('admin.publisher.add') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="form-group">
                        <label for="nama">Nama Penerbit</label>
                        <input type="text" class="form-control" id="nama" name="nama_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat Penerbit</label>
                        <input type="text" class="form-control" id="alamat" name="alamat_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="telepon">No Telepon Penerbit</label>
                        <input type="text" class="form-control" id="telepon" name="no_telepon_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Penerbit</label>
                        <input type="email" class="form-control" id="email" name="email_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="password">Password Penerbit</label>
                        <input type="password" class="form-control" id="password" name="password_penerbit" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Penerbit -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Penerbit</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="editUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="editUsername" name="username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-nama">Nama Penerbit</label>
                        <input type="text" class="form-control" id="edit-nama" name="nama_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-alamat">Alamat Penerbit</label>
                        <input type="text" class="form-control" id="edit-alamat" name="alamat_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-telepon">No Telepon Penerbit</label>
                        <input type="text" class="form-control" id="edit-telepon" name="no_telepon_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email Penerbit</label>
                        <input type="email" class="form-control" id="edit-email" name="email_penerbit" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-password">Password Penerbit</label>
                        <input type="password" class="form-control" id="edit-password" name="password_penerbit">
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<script>
    function openEditModal(id) {
        const form = document.getElementById('editForm');
        form.action = `/admin/publisher/edit/${id}`;

        fetch(`/admin/publisher/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('editUsername').value = data.username;
                document.getElementById('edit-nama').value = data.nama_penerbit;
                document.getElementById('edit-alamat').value = data.alamat_penerbit;
                document.getElementById('edit-telepon').value = data.no_telepon_penerbit;
                document.getElementById('edit-email').value = data.email_penerbit; 
                document.getElementById('edit-password').value = ''; // Leave password field empty for security
                openModal('editModal');
            })
            .catch(error => console.error('Error:', error));
    }

    function openModal(modalId) {
        $('#' + modalId).modal('show');
    }

    function closeModal(modalId) {
        $('#' + modalId).modal('hide');
    }

    document.querySelectorAll('.close').forEach(button => {
        button.addEventListener('click', function() {
            const modalId = button.closest('.modal').id;
            closeModal(modalId);
        });
    });
</script>
@endsection

@section('styles')
<style>
    .action-buttons {
        display: flex;
        gap: 5px;
    }

    .action-buttons button,
    .action-buttons form {
        flex: 1;
    }

    .action-buttons button,
    .action-buttons form button {
        width: 100%;
    }
</style>
@endsection
