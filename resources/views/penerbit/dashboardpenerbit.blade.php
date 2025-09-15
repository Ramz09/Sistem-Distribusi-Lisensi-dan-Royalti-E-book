@extends('layouts.layoutdashboardpenerbit')

@section('content')
@if($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Ebook</h1>
    {{-- <button class="btn btn-success" onclick="openModal('addModal')">Tambah Ebook</button> --}}
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Ebook</th>
                        <th>Tahun Terbit</th>
                        <th>Penulis</th>
                        <th>Harga 1 Bulan</th>
                        <th>Harga 12 Bulan</th>
                        <th>Harga Permanen</th>
                        <th>Nama Penerbit</th>
                        <th>Persentase Royalti</th>
                        <th>Cover</th>
                        <th>Link Ebook</th>
                        <th>Sinopsis</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ebooks as $index => $ebook)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $ebook->judul }}</td>
                        <td>{{ $ebook->tahun_terbit }}</td>
                        <td>{{ $ebook->namapenulis ?? 'Penulis tidak ditemukan' }}</td> <!-- Menampilkan nama penulis -->
                        <td>{{ $ebook->harga_1_bulan }}</td>
                        <td>{{ $ebook->harga_12_bulan }}</td>
                        <td>{{ $ebook->harga_permanen }}</td>
                        <td>{{ $ebook->penerbit->nama_penerbit }}</td>
                        <td>{{ $ebook->persentase_royalti == 0 ? 'Menunggu ditetapkan' : $ebook->persentase_royalti }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $ebook->cover) }}" target="_blank">
                                <img src="{{ asset('storage/' . $ebook->cover) }}" alt="Cover" width="50" height="50">
                            </a>
                        </td>
                        <td><a href="{{ asset('storage/' . $ebook->link_ebook) }}" target="_blank">Lihat Ebook</a></td>
                        <td>{{ $ebook->sinopsis }}</td>
                        <td class="action-buttons">
                            <button class="btn btn-warning btn-sm" onclick="openEditModal({{ $ebook->id }})">✏️</button>
                            <form action="{{ route('penerbit.deleteEbook', $ebook->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus E-book ini?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" style="width: 2.6em">🗑️</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $ebooks->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Ebook -->
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Ebook</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="{{ route('penerbit.addEbook') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="judul_ebook">Judul Ebook</label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul Ebook" required>
                    </div>
                    <div class="form-group">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" placeholder="Masukkan Tahun Terbit" required>
                    </div>
                    <div class="form-group">
                        <label for="penulis">Penulis</label>
                        <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Masukkan Nama Penulis" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_satu_bulan">Harga 1 Bulan</label>
                        <input type="number" class="form-control" id="harga_1_bulan" name="harga_1_bulan" placeholder="Masukkan Harga 1 Bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_dua_belas_bulan">Harga 12 Bulan</label>
                        <input type="number" class="form-control" id="harga_12_bulan" name="harga_12_bulan" placeholder="Masukkan Harga 12 Bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_permanen">Harga Permanen</label>
                        <input type="number" class="form-control" id="harga_permanen" name="harga_permanen" placeholder="Masukkan Harga Permanen" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="cover">Cover (PNG/JPG, Max 1MB)</label>
                        <input type="file" class="form-control" id="cover" name="cover" required>
                    </div>
                    <div class="form-group">
                        <label for="file_ebook">File Ebook (PDF, Max 5MB)</label>
                        <input type="file" class="form-control" id="link_ebook" name="link_ebook" required>
                    </div>
                    <div class="form-group">
                        <label for="sinopsis">Sinopsis</label>
                        <textarea class="form-control" id="sinopsis" name="sinopsis" rows="3" placeholder="Masukkan Sinopsis" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Edit Ebook -->
<!-- Modal Edit Ebook -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Ebook</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" action="{{ route('penerbit.editEbook', 0) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="edit-judul">Judul Ebook</label>
                        <input type="text" class="form-control" id="edit-judul" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-tahun_terbit">Tahun Terbit</label>
                        <input type="number" class="form-control" id="edit-tahun_terbit" name="tahun_terbit" required>
                    </div>
                    <!-- Penulis field removed as per the requirement -->

                    <div class="form-group">
                        <label for="edit-harga_1_bulan">Harga 1 Bulan</label>
                        <input type="number" class="form-control" id="edit-harga_1_bulan" name="harga_1_bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-harga_12_bulan">Harga 12 Bulan</label>
                        <input type="number" class="form-control" id="edit-harga_12_bulan" name="harga_12_bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-harga_permanen">Harga Permanen</label>
                        <input type="number" class="form-control" id="edit-harga_permanen" name="harga_permanen" required>
                    </div>
                    
                    <!-- Add field for Royalti -->
                    <div class="form-group">
                        <label for="edit-persentase_royalti">Persentase Royalti (%)</label>
                        <input type="number" class="form-control" id="edit-persentase_royalti" name="persentase_royalti" placeholder="Masukkan Persentase Royalti" min="0" max="100" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="edit-cover">Cover</label>
                        <input type="file" class="form-control" id="edit-cover" name="cover" accept=".png, .jpg" >
                    </div>
                    <div class="form-group">
                        <label for="edit-link_ebook">File Ebook</label>
                        <input type="file" class="form-control" id="edit-link_ebook" name="link_ebook" accept=".pdf"  >
                    </div>
                    <div class="form-group">
                        <label for="edit-sinopsis">Sinopsis</label>
                        <textarea class="form-control" id="edit-sinopsis" name="sinopsis" rows="3" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('modals')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@if(Session::has('update_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Data Berhasil Diubah',
        text: 'Perubahan data telah berhasil disimpan.',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

@if(Session::has('error_edit'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Edit Ebook Gagal',
        text: 'Perubahab Ebook gagal disimpan.',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif



@if(Session::has('delete_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Data Berhasil Dihapus',
        text: 'Penghapusan data berhasil dilakukan.',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

<script>
    document.getElementById('editModal').addEventListener('submit', function(event) {
        const coverInput = document.getElementById('edit-cover');
        const ebookInput = document.getElementById('edit-link_ebook');
        const maxSize = 40 * 1024 * 1024; // 38 MB in bytes

        let totalSize = 0;

        // Cek ukuran file cover jika dipilih
        if (coverInput.files[0]) {
            totalSize += coverInput.files[0].size;
        }

        // Cek ukuran file ebook jika dipilih
        if (ebookInput.files[0]) {
            totalSize += ebookInput.files[0].size;
        }

        // Jika ukuran total melebihi batas, tampilkan alert dan batalkan pengiriman form
        if (totalSize > maxSize) {
            event.preventDefault(); // Prevent form submission
            Swal.fire({
                title: 'Error!',
                text: 'Total ukuran file Cover dan eBook tidak boleh lebih dari 40MB.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
</script>

<script>
   function openEditModal(id) {
    const form = document.getElementById('editForm');
    form.action = `/penerbit/edit-ebook/${id}`;

    fetch(`/penerbit/ebook/${id}`)
        .then(response => response.json())
        .then(data => {
            document.getElementById('edit-judul').value = data.judul;
            document.getElementById('edit-tahun_terbit').value = data.tahun_terbit;
            // No longer need to populate the penulis field as it is removed
            document.getElementById('edit-harga_1_bulan').value = data.harga_1_bulan;
            document.getElementById('edit-harga_12_bulan').value = data.harga_12_bulan;
            document.getElementById('edit-harga_permanen').value = data.harga_permanen;
            document.getElementById('edit-persentase_royalti').value = data.persentase_royalti; // Set persentase royalti
            document.getElementById('edit-sinopsis').value = data.sinopsis;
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
</script>
@endsection
