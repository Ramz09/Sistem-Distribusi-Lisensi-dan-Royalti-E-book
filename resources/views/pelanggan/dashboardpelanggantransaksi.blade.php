@extends('layouts.layoutdashboardpelanggan')

@section('title', 'Transaksi Pelanggan')

@section('custom-css')
    <style>
        .table {
            margin-top: 40px;
        }
        .table th, .table td {
            text-align: center;
            vertical-align: middle;
        }
        .status-pending {
            color: orange;
        }
        .status-approved {
            color: green;
        }
        .status-rejected {
            color: red;
        }
        html, body {
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1; /* Ini membuat konten utama mengambil sisa ruang yang tersedia */
        }

        footer {
            position: relative;
            bottom: 0;
            width: 100%;
        }
    </style>
@endsection

@section('content')
    <div class="container">
        <h1 class="text-center mt-4">Status Transaksi Ebook</h1>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal Transaksi</th>
                    <th>Judul Ebook</th>
                    <th>Email Penerbit</th> <!-- Kolom baru untuk Email Penerbit -->
                    <th>Total Harga</th>
                    <th>Jumlah Beli 1 Bulan</th>
                    <th>Jumlah Beli 12 Bulan</th>
                    <th>Jumlah Beli Permanen</th>
                    <th>Bukti Pembayaran</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi as $index => $trans)
                    <tr>
                        <td>{{ ($transaksi->currentPage() - 1) * $transaksi->perPage() + $index + 1 }}</td>
                        <td>{{ $trans->created_at->format('d-m-Y H:i:s') }}</td>
                        <td>{{ $trans->ebook->judul }}</td>
                        <td>{{ $trans->ebook->penerbit->email_penerbit }}</td>
                        <td>Rp {{ number_format($trans->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $trans->jumlah_1_bulan }}</td>
                        <td>{{ $trans->jumlah_12_bulan }}</td>
                        <td>{{ $trans->jumlah_permanen }}</td>
                        <td><a href="{{ asset('storage/' . $trans->bukti_pembayaran) }}" target="_blank">Lihat Bukti</a></td>
                        <td>
                            @if ($trans->status == 'Pending')
                                <span class="status-pending">Pending</span>
                            @elseif ($trans->status == 'Berhasil')
                                <span class="status-approved">Berhasil</span>
                            @else
                                <span class="status-rejected">Ditolak</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-4">
            {{ $transaksi->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
@endsection
