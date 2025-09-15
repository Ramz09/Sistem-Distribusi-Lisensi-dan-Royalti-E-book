@extends('layouts.layoutdashboardpembaca')

@section('title', 'Lisensi Pembaca')

@section('custom-css')
    <style>
        .status-valid {
            color: green;
        }

        .status-expired {
            color: red;
        }
        .main-content {
            flex: 1; /* Ini membuat konten utama mengambil sisa ruang yang tersedia */
        }
        footer {
            position: relative;
            bottom: 0;
            width: 100%;
        }
        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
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
                </tr>
            </thead>
            <tbody>
                @forelse ($licenses as $index => $license)
                    @if($license->jumlah > 0)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ \Carbon\Carbon::parse($license->waktu_mulai)->format('d-m-Y H:i:s') }}</td>
                        <td>
                            {{ $license->waktu_berakhir ? \Carbon\Carbon::parse($license->waktu_berakhir)->format('d-m-Y H:i:s') : '-' }}
                        </td>
                        <td>{{ $license->ebook->judul }}</td>
                        <td>
                            @if($license->status == 'valid')
                            <a href="{{ route('pembaca.bacaEbook', ['license_id' => $license->id]) }}" target="_blank">Baca Buku</a> 
                                {{-- <a href="{{ route('pembaca.downloadEbook', ['license_id' => $license->id]) }}" target="_blank">Download</a> --}}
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
                    </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Tidak ada lisensi yang tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <!-- Pagination links -->
<div class="d-flex justify-content-center mt-4">
    {{ $licenses->onEachSide(1)->links('pagination::bootstrap-4') }}
</div>
    </div>

@endsection
