@extends('layouts.layoutdashboardpenerbit')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Daftar Transaksi Ebook</h1>
</div>
<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Tanggal Transaksi</th>
                        <th>Judul Ebook</th>
                        <th>Pembeli</th>
                        <th>Email Pembeli</th> <!-- Kolom baru untuk Email Pelanggan -->
                        <th>Total Harga</th>
                        <th>Jumlah Beli 1 Bulan</th>
                        <th>Jumlah Beli 12 Bulan</th>
                        <th>Jumlah Beli Permanen</th>
                        <th>Bukti Pembayaran</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($transaksis as $index => $transaksi)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $transaksi->created_at->format('d-m-Y H:i:s') }}</td>
                        <td>{{ $transaksi->ebook->judul }}</td>
                        <td>
                            @if($transaksi->role_user == 'pembaca')
                                {{ optional($transaksi->user)->nama_pembaca ?? 'N/A' }}
                            @else
                                {{ optional($transaksi->user)->nama_pelanggan ?? 'N/A' }}
                            @endif
                        </td>
                        <td>
                            @if($transaksi->role_user == 'pembaca')
                                {{ optional($transaksi->user)->email_pembaca ?? 'N/A' }}
                            @else
                                {{ optional($transaksi->user)->email_pelanggan ?? 'N/A' }}
                            @endif
                        </td>
                        <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                        <td>{{ $transaksi->jumlah_1_bulan }}</td>
                        <td>{{ $transaksi->jumlah_12_bulan }}</td>
                        <td>{{ $transaksi->jumlah_permanen }}</td>
                        <td>
                            <a href="{{ asset('storage/' . $transaksi->bukti_pembayaran) }}" target="_blank">Lihat Bukti</a>
                        </td>
                        <td>{{ $transaksi->status }}</td>
                        <td class="text-center">
                            @if($transaksi->status == 'Pending')
                            <button class="btn btn-success btn-sm" onclick="approveTransaksi({{ $transaksi->id }})">✔️</button>
                            <button class="btn btn-danger btn-sm" onclick="rejectTransaksi({{ $transaksi->id }})">❌</button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
                
                
                
                
            </table>
        </div>
        <div class="d-flex justify-content-center">
            {{ $transaksis->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>

<script>
    function approveTransaksi(id) {
        if (confirm('Apakah Anda yakin ingin menyetujui transaksi ini?')) {
            window.location.href = `/penerbit/transaksi/approve/${id}`;
        }
    }

    function rejectTransaksi(id) {
        if (confirm('Apakah Anda yakin ingin menolak transaksi ini?')) {
            window.location.href = `/penerbit/transaksi/reject/${id}`;
        }
    }
</script>
@endsection
