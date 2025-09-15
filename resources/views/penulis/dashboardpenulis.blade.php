@extends('layouts.layoutdashboardpenulis')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Naskah</h1>
    <button class="btn btn-success" onclick="openModal('addModal')">Tambah Naskah</button>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Naskah</th>
                        <th>Nama Penerbit</th>
                        <th>Email Penerbit</th>
                        <th>Link Ebook</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($naskahs as $naskah)
                    <tr>
                        <td>{{ $loop->iteration + ($naskahs->currentPage() - 1) * $naskahs->perPage() }}</td>
                        <td>{{ $naskah->judul }}</td>
                        <td><a href="#" onclick="previewPDF('{{ Storage::url($naskah->naskah) }}')">Lihat PDF</a></td>
                        <td>{{ $naskah->penerbit->nama_penerbit ?? 'Belum Ditetapkan' }}</td>
                        <td>{{ $naskah->penerbit->email_penerbit }}</td>
                        <td>
                            @if($naskah->ebook)
                                <a href="{{ Storage::url($naskah->ebook->link_ebook) }}" target="_blank">Lihat Ebook</a>
                            @else
                                Belum tersedia
                            @endif
                        </td>
                        <td class="action-buttons">
                            <button class="btn btn-warning btn-sm" onclick="openEditModal({{ $naskah->id }})">✏️</button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Tambahkan Pagination Controls -->
<div class="d-flex justify-content-center">
    {{ $naskahs->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>

<!-- Modal Tambah Naskah -->
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Naskah</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="tambahNaskah" action="{{ route('penulis.addNaskah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="judul">Judul Naskah</label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul Naskah" required>
                    </div>
                    <div class="form-group">
                        <label for="naskah">Naskah</label>
                        <input type="file" class="form-control" id="naskah" name="naskah" required accept=".pdf, .docx, .doc">
                    </div>
                    <div class="form-group position-relative">
                        <label for="nama_penerbit">Nama Penerbit</label>
                        <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" placeholder="Masukkan Nama Penerbit yang Dituju" required autocomplete="off" oninput="getSuggestions()">
                        <div id="suggestions" class="suggestions-box position-absolute w-100" style="z-index: 9999; display: none;"></div>
                    </div>
                    <!-- Tidak ada input untuk link_ebook karena akan diisi otomatis dengan 'Proses' -->
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah Naskah -->
<div id="addModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Naskah</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="tambahNaskah" action="{{ route('penulis.addNaskah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="form-group">
                        <label for="judul">Judul Naskah</label>
                        <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul Naskah" required>
                    </div>
                    <div class="form-group">
                        <label for="naskah">Naskah</label>
                        <input type="file" class="form-control" id="naskah" name="naskah" required accept=".pdf, .doc, .docx">
                    </div>
                    <div class="form-group position-relative">
                        <label for="nama_penerbit">Nama Penerbit</label>
                        <input type="text" class="form-control" id="nama_penerbit" name="nama_penerbit" placeholder="Masukkan Nama Penerbit yang Dituju" required autocomplete="off" oninput="getSuggestions()">
                        <div id="suggestions" class="suggestions-box position-absolute w-100" style="z-index: 9999; display: none;"></div>
                    </div>
                    
                    <!-- Tidak ada input untuk link_ebook karena akan diisi otomatis dengan 'Proses' -->
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>


<!-- Modal Edit Naskah -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Naskah</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="edit-judul">Judul Naskah</label>
                        <input type="text" class="form-control" id="edit-judul" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label for="edit-naskah">Naskah</label>
                        <input type="file" class="form-control" id="edit-naskah" name="naskah" accept=".pdf, .doc, .docx">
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
@if(Session::has('error'))
<script>
    Swal.fire({
        icon: 'error',
        title: 'Error',
        text: '{{ Session::get('error') }}',
        showConfirmButton: true,
    });
</script>
@endif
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

<script>
    document.getElementById('tambahNaskah').addEventListener('submit', function(event) {
        const naskahInput = document.getElementById('naskah');
        const maxSize = 40 * 1024 * 1024; // 40 MB in bytes

        let totalSize = 0;

        // Cek ukuran file naskah jika dipilih
        if (naskahInput.files[0]) {
            totalSize += naskahInput.files[0].size;
        }

        // Jika ukuran total melebihi batas, tampilkan alert dan batalkan pengiriman form
        if (totalSize > maxSize) {
            event.preventDefault(); // Prevent form submission
            Swal.fire({
                title: 'Error!',
                text: 'Total ukuran file naskah tidak boleh lebih dari 40MB.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
</script>

<script>
    document.getElementById('editForm').addEventListener('submit', function(event) {
        const naskahInput = document.getElementById('edit-naskah');
        const maxSize = 40 * 1024 * 1024; // 40 MB in bytes

        let totalSize = 0;

        // Cek ukuran file naskah jika dipilih
        if (naskahInput.files[0]) {
            totalSize += naskahInput.files[0].size;
        }

        // Jika ukuran total melebihi batas, tampilkan alert dan batalkan pengiriman form
        if (totalSize > maxSize) {
            event.preventDefault(); // Prevent form submission
            Swal.fire({
                title: 'Error!',
                text: 'Total ukuran file naskah tidak boleh lebih dari 40MB.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
</script>

<script>
    document.getElementById('editForm').addEventListener('submit', function(event) {
        const naskahInput = document.getElementById('edit-naskah');
        const maxSize = 40 * 1024 * 1024; // 40 MB in bytes

        let totalSize = 0;

        // Cek ukuran file naskah jika dipilih
        if (naskahInput.files[0]) {
            totalSize += naskahInput.files[0].size;
        }

        // Jika ukuran total melebihi batas, tampilkan alert dan batalkan pengiriman form
        if (totalSize > maxSize) {
            event.preventDefault(); // Prevent form submission
            Swal.fire({
                title: 'Error!',
                text: 'Total ukuran file naskah tidak boleh lebih dari 40MB.',
                icon: 'error',
                confirmButtonText: 'OK'
            });
        }
    });
</script>

<script>

function openEditModal(id) {
    fetch(`/penulis/naskah/${id}`)
    .then(response => response.json())
    .then(data => {
        const form = document.getElementById('editForm');
        form.action = `/penulis/edit-naskah/${id}`;

        document.getElementById('edit-judul').value = data.judul;

        openModal('editModal');
    })
    .catch(error => console.error('Error:', error));
}

function previewPDF(url) {
    window.open(url, '_blank');
}

function deleteNaskah(id) {
    
    if (confirm('Apakah Anda yakin ingin menghapus naskah ini?')) {
        fetch(`/penulis/delete-naskah/${id}`, {
            method: 'DELETE',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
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
        $('#' + modalId).modal('show');
    }

    function closeModal(modalId) {
        $('#' + modalId).modal('hide');
    }
    function getSuggestions() {
    const query = document.getElementById('nama_penerbit').value;
    
    if (query.length >= 1) {
        fetch(`/penulis/search-penerbit?query=${query}`)
            .then(response => response.json())
            .then(data => {
                let suggestionsBox = document.getElementById('suggestions');
                suggestionsBox.innerHTML = '';
                
                if (data.length > 0) {
                    suggestionsBox.style.display = 'block';
                    data.slice(0, 5).forEach(item => {
                        suggestionsBox.innerHTML += `<div class="suggestion-item" onclick="selectSuggestion('${item.nama_penerbit}')">${item.nama_penerbit}</div>`;
                    });
                } else {
                    suggestionsBox.style.display = 'none';
                }
            })
            .catch(error => console.error('Error fetching suggestions:', error));
    } else {
        document.getElementById('suggestions').style.display = 'none';
    }
}

function selectSuggestion(value) {
    document.getElementById('nama_penerbit').value = value;
    document.getElementById('suggestions').style.display = 'none';
}

</script>
@endsection
