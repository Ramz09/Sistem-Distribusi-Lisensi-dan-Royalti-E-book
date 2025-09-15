@extends('layouts.layoutdashboardpenerbit')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Naskah</h1>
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
                        {{-- <th>Link Ebook</th> --}}
                        <th>Penulis</th>
                        <th>No Telepon</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($naskahs as $index => $naskah)
                    <tr>
                        <td>{{ ($naskahs->currentPage() - 1) * $naskahs->perPage() + $index + 1 }}</td>
                        <td>{{ $naskah->judul }}</td>
                        <td><a href="{{ Storage::url($naskah->naskah) }}" target="_blank">Lihat PDF</a></td>
                        {{-- <td>
                            @if($naskah->ebook)
                                <a href="{{ Storage::url($naskah->ebook->link_ebook) }}" target="_blank">Lihat Ebook</a>
                            @else
                                Belum tersedia
                            @endif
                        </td> --}}
                        <td>{{ $naskah->penulis->namapenulis }}</td>
                        <td>{{ $naskah->penulis->noteleponpenulis }}</td>
                        <td>{{ $naskah->penulis->emailpenulis }}</td>
                        <td class="action-buttons">
                            <!-- Tombol Tambah Ebook -->
                            @if(!$naskah->ebook)
                            <button class="btn btn-success btn-sm" 
                            onclick="openAddEbookModal({{ $naskah->id }}, {{ $naskah->penulis->id ?? 'null' }}, '{{ Session::get('penerbit_nama') }}')" 
                                style="background-color: green;">Tambah Ebook</button>
                            @endif
                        
                            <!-- Tombol Hapus -->
                            <form action="{{ route('penerbit.deleteNaskah', $naskah->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menghapus naskah ini?');">
                                @if(!$naskah->ebook)
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" style="background-color: red; color: white;">
                                    Hapus Naskah
                                </button>
                                @endif
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        <!-- Pagination Links -->
        <div class="d-flex justify-content-center">
            {{ $naskahs->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<!-- Modal Tambah Ebook -->
<div id="addEbookModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Ebook</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="addEbookForm" action="{{ route('penerbit.addEbookFromNaskah') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" id="naskah_id" name="naskah_id" value="">
                    <input type="hidden" id="penulis_id" name="penulis_id" value="">
                    <input type="hidden" id="penerbit" name="penerbit" value=""> <!-- Tambahkan input untuk penerbit -->
                    
                    <div class="form-group">
                        <label for="judul">Judul Ebook</label>
                        <input type="text" class="form-control" id="judul" name="judul" required>
                    </div>
                    <div class="form-group">
                        <label for="tahun_terbit">Tahun Terbit</label>
                        <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_1_bulan">Harga 1 Bulan</label>
                        <input type="number" class="form-control" id="harga_1_bulan" name="harga_1_bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_12_bulan">Harga 12 Bulan</label>
                        <input type="number" class="form-control" id="harga_12_bulan" name="harga_12_bulan" required>
                    </div>
                    <div class="form-group">
                        <label for="harga_permanen">Harga Permanen</label>
                        <input type="number" class="form-control" id="harga_permanen" name="harga_permanen" required>
                    </div>
                    <div class="form-group">
                        <label for="persentase_royalti">Persentase Royalti (%)</label>
                        <input type="number" class="form-control" id="persentase_royalti" name="persentase_royalti" required>
                    </div>
                    <div class="form-group">
                        <label for="sinopsis">Sinopsis</label>
                        <textarea class="form-control" id="sinopsis" name="sinopsis" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="cover">Cover</label>
                        <input type="file" class="form-control" id="cover" name="cover" required accept=".png, .jpg">
                    </div>
                    <div class="form-group">
                        <label for="link_ebook">Upload Ebook</label>
                        <input type="file" class="form-control" id="link_ebook" name="link_ebook" accept=".pdf" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>
    </div>
</div>



<!-- Modal Edit Link Ebook -->
<div id="editModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Link Ebook</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form id="editForm" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label for="edit-link_ebook">Link Ebook</label>
                        <input type="text" class="form-control" id="edit-link_ebook" name="link_ebook" required placeholder="Masukkan Link Ebook">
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
@if(Session::has('upload_success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Ebook Berhasil Ditambahkan',
        text: 'Penambahan ebook berhasil dilakukan!',
        showConfirmButton: false,
        timer: 3000
    });
</script>
@endif

@if(Session::has('upload_error'))
<script>
    Swal.fire({
        title: 'Gagal!',
        text: '{{ Session::get('error') }}',
        icon: 'error',
        text: 'Ebook gagal ditambahkan!',
        confirmButtonText: 'OK'
    });
</script>
@endif

<script>
    document.getElementById('addEbookForm').addEventListener('submit', function(event) {
        const coverInput = document.getElementById('cover');
        const ebookInput = document.getElementById('link_ebook');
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
        fetch(`/penerbit/ebook/${id}`)
        .then(response => response.json())
        .then(data => {
            const form = document.getElementById('editForm');
            form.action = `/penerbit/update-naskah/${id}`;
           
            openModal('editModal');
        })
        .catch(error => console.error('Error:', error));
    }
    function openAddEbookModal(naskahId, penulisId = null, penerbit) {
    const naskahIdInput = document.getElementById('naskah_id');
    const penulisIdInput = document.getElementById('penulis_id');
    const penerbitInput = document.getElementById('penerbit');

    // Pastikan input ada di DOM sebelum diisi
    if (naskahIdInput && penulisIdInput && penerbitInput) {
        naskahIdInput.value = naskahId;  // Mengatur nilai naskah_id di sini
        penulisIdInput.value = penulisId !== null ? penulisId : ''; // Mengatur nilai penulis_id
        penerbitInput.value = penerbit;  // Mengatur penerbit

        // Buka modal setelah nilai diatur
        openModal('addEbookModal');
    } else {
        console.error('Elemen input tidak ditemukan.');
    }
}



    function openModal(modalId) {
        $('#' + modalId).modal('show');
    }

    function closeModal(modalId) {
        $('#' + modalId).modal('hide');
    }
    @if(Session::has('success'))
        Swal.fire({
            title: 'Sukses!',
            text: '{{ Session::get('success') }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    @endif
</script>

@endsection
