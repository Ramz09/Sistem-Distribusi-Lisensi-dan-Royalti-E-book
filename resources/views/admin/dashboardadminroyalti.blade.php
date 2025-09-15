@extends('layouts.layoutdashboard')

@section('content')


<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Royalti</h1>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Ebook</th>
                        <th>Nama Penerbit</th>
                        <th>Nama Penulis</th>
                        <th>No Telepon Penerbit</th>
                        <th>Email Penerbit</th>
                        <th>Harga 1 Bulan</th>
                        <th>Harga 12 Bulan</th>
                        <th>Harga Permanen</th>
                        <th>Persentase Royalti</th>
                        <th>Aksi</th> <!-- Kolom Aksi -->
                    </tr>
                </thead>
                <tbody>
                    @foreach($ebooks as $index => $ebook)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $ebook->judul }}</td>
                        <td>{{ $ebook->penerbit->nama_penerbit }}</td>
                        <td>{{ $ebook->penulis }}</td>
                        <td>{{ $ebook->penerbit->no_telepon_penerbit }}</td>
                        <td>{{ $ebook->penerbit->email_penerbit }}</td>
                        <td>{{ $ebook->harga_1_bulan }}</td>
                        <td>{{ $ebook->harga_12_bulan }}</td>
                        <td>{{ $ebook->harga_permanen }}</td>
                        <td>{{ $ebook->persentase_royalti == 0 ? 'Menunggu ditetapkan' : $ebook->persentase_royalti }}</td>
                        <td>
                            <button class="btn btn-warning btn-sm" onclick="openEditModal({{ $ebook->id }})">✏️</button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Edit Royalti -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tetapkan Persentase Royalti</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="persentase_royalti">Persentase Royalti</label>
                        <input type="number" class="form-control" id="persentase_royalti" name="persentase_royalti" placeholder="Tetapkan Royalti" required>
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
        form.action = `/admin/edit-royalti/${id}`; // Sesuaikan dengan rute untuk mengedit royalti

        // Bisa tambahkan AJAX request untuk mendapatkan data yang ada sebelumnya, jika diperlukan
        fetch(`/admin/royalti/${id}`)
            .then(response => response.json())
            .then(data => {
                document.getElementById('persentase_royalti').value = data.persentase_royalti || ''; // Mengisi input dengan nilai yang ada atau kosong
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
