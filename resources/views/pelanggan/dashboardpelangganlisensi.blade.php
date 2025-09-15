@extends('layouts.layoutdashboardpelanggan')

@section('title', 'Lisensi Pelanggan')

@section('custom-css')
    <style>
        .status-valid {
            color: green;
        }

        .status-expired {
            color: red;
        }
        .main-content {
            flex: 1;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        #usernamePreview {
    z-index: 1000;
    width: 100%;
    margin-top: 40px; /* Sesuaikan nilai ini sesuai kebutuhan */
}
    </style>
@endsection

@section('content')
    <div class="container">
        <h1 class="text-center mt-4">Daftar Lisensi Ebook Anda</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Aktivasi</th>
                    <th>Tanggal Expired</th>
                    <th>Judul Ebook</th>
                    <th>Link Ebook</th>
                    <th>Durasi</th>
                    <th>Jumlah Lisensi</th>
                    <th>Status</th>
                    <th>Aksi</th> <!-- Tambahkan kolom aksi -->
                </tr>
            </thead>
            <tbody>
                @forelse ($licenses as $index => $license)
                    @if($license->jumlah > 0) <!-- Menampilkan lisensi dengan jumlah > 0 -->
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($license->waktu_mulai)->format('d-m-Y H:i:s') }}</td>
                        <td>{{ $license->waktu_berakhir ? \Carbon\Carbon::parse($license->waktu_berakhir)->format('d-m-Y H:i:s') : '-' }}</td>
                        <td>{{ $license->ebook->judul }}</td>
                        <td>
                            @if($license->status == 'valid')
                                {{-- <a href="{{ route('pelanggan.downloadEbook', ['license_id' => $license->id]) }}" target="_blank">Download</a> --}}
                                <a href="{{ route('pelanggan.bacaEbook', ['license_id' => $license->id]) }}" target="_blank">Baca Buku</a>

                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($license->durasi == 0)
                                Permanen
                            @elseif($license->durasi == 1)
                                1 Bulan
                            @else
                                {{ $license->durasi }} Bulan
                            @endif
                        </td>
                        <td>{{ $license->jumlah }}</td>
                        <td class="{{ $license->status == 'valid' ? 'status-valid' : 'status-expired' }}">
                            {{ ucfirst($license->status) }}
                        </td>
                        <td>
                            @if($license->status == 'valid')
                                <!-- Form untuk membagikan lisensi -->
                                <form action="{{ route('pelanggan.bagikanLisensi', ['license_id' => $license->id]) }}" method="POST">
                                    @csrf
                                    <div class="input-group position-relative">
                                        <input type="text" name="username_pembaca" class="form-control" id="usernameInput" placeholder="Masukkan Username Pembaca" required oninput="searchUsername(this.value)">
                                        <ul id="usernamePreview" class="list-group position-absolute" style="z-index: 1000; width: 100%;"></ul>
                                        <button type="submit" class="btn btn-success">Bagikan</button>
                                    </div>
                                </form>
                            @else
                                <!-- Tombol untuk menghapus lisensi -->
                                <form action="{{ route('pelanggan.hapusLisensi', ['license_id' => $license->id]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada lisensi yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $licenses->onEachSide(1)->links('pagination::bootstrap-4') }}
    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if (session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil',
            text: '{{ session('success') }}'
        });
    </script>
@endif

@if ($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal',
            text: '{{ $errors->first() }}'
        });
    </script>
@endif
@endsection

<script>

    
    function searchUsername(query) {
    // Hanya melakukan pencarian jika panjang query lebih dari 1 karakter
    if (query.length < 2) {
        document.getElementById('usernamePreview').innerHTML = ''; // Bersihkan preview jika input terlalu pendek
        return;
    }

    // Fetch data dari backend
    fetch(`{{ route('pelanggan.searchUsername') }}?query=${query}`)
        .then(response => response.json())
        .then(usernames => {
            const previewContainer = document.getElementById('usernamePreview');
            previewContainer.innerHTML = ''; // Kosongkan preview list

            usernames.forEach(username => {
                const listItem = document.createElement('li');
                listItem.className = 'list-group-item list-group-item-action';
                listItem.textContent = username;

                // Set nilai input saat salah satu preview diklik
                listItem.addEventListener('click', () => {
                    document.getElementById('usernameInput').value = username;
                    previewContainer.innerHTML = ''; // Bersihkan preview setelah memilih
                });

                previewContainer.appendChild(listItem);
            });
        });
}

    // Hide preview when clicking outside
    document.addEventListener('click', (e) => {
        if (!e.target.closest('.input-group')) {
            document.getElementById('usernamePreview').innerHTML = '';
        }
    });
</script>