@extends('layouts.layoutdashboardpenulis')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Ebook Berdasarkan Naskah</h1>
</div>

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul Naskah</th>
                        <th>Judul Ebook</th>
                        <th>Harga 1 Bulan</th>
                        <th>Harga 12 Bulan</th>
                        <th>Harga Permanen</th>
                        <th>Persentase Royalti</th>
                        <th>Nama Penerbit</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($naskahs as $index => $naskah)
                        @if ($naskah->ebook) 
                            <tr>
                                <td>{{ $index + 1 + ($naskahs->currentPage() - 1) * $naskahs->perPage() }}</td>
                                <td>{{ $naskah->judul }}</td>
                                <td>{{ $naskah->ebook->judul }}</td>
                                <td>{{ $naskah->ebook->harga_1_bulan }}</td>
                                <td>{{ $naskah->ebook->harga_12_bulan }}</td>
                                <td>{{ $naskah->ebook->harga_permanen }}</td>
                                <td>{{ $naskah->ebook->persentase_royalti }}%</td>
                                <td>{{ $naskah->ebook->penerbit->nama_penerbit ?? 'Belum Ditetapkan' }}</td>
                            </tr>
                        @else
                            <tr>
                                <td>{{ $index + 1 + ($naskahs->currentPage() - 1) * $naskahs->perPage() }}</td>
                                <td>{{ $naskah->judul }}</td>
                                <td colspan="7" class="text-center">E-book Belum Tersedia</td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Pagination Controls -->
<div class="d-flex justify-content-center">
    {{ $naskahs->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>

@endsection
