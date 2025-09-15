@extends('layouts.layoutdashboardpenerbit')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1 class="h3">Royalti</h1>
</div>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

    <style>
        .card-custom {
            border: none;
            border-radius: 15px;
            background: linear-gradient(145deg, #ffffff, #e6e6e6);
            box-shadow: 6px 6px 12px rgba(0, 0, 0, 0.1), -6px -6px 12px rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease-in-out;
            padding: 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            height: 300px;
        }

        .card-custom:hover {
            transform: translateY(-10px);
        }

        .card-title {
            font-size: 1.6rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }

        .card-value {
            font-size: 3rem;
            font-weight: bold;
            color: green;
        }

        .text-royalty {
            color: #ff4757;
        }

        .icon {
            padding-top: 30px;
            font-size: 4rem;
            color: green;
            margin-bottom: 20px;
        }

        .icon-royalty {
            color: #ff4757;
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            .icon {
                font-size: 2rem;
                margin-right: 20px;
            }

            .card-value {
                font-size: 2rem;
            }

            .card-custom {
                padding: 15px;
            }
        }
    </style>

    
<div class="container my-5">
    <div class="row g-4">
        <!-- Card Jumlah Pendapatan -->
        
        <div class="col-md-6">
            <div class="card card-custom">
                <i class="fas fa-dollar-sign icon"></i>
                <div>
                    @php
                    $currentMonth = \Carbon\Carbon::now()->format('Y-m'); // Mendapatkan bulan saat ini
                @endphp

                @foreach($pendapatanBulanan as $bulan => $data)
                    @if($bulan === $currentMonth) <!-- Hanya tampilkan pendapatan untuk bulan saat ini -->
                        <h5 class="card-title">{{ \Carbon\Carbon::parse($bulan)->format('F Y') }}</h5>
                        <h5 class="card-title">Total Pendapatan</h5>
                        <p class="card-value">Rp {{ number_format($data['total_pendapatan'], 0, ',', '.') }}</p>
                    @endif
                @endforeach
                </div>
            </div>
        </div>
        

        <!-- Card Royalti Yang Harus Dibayarkan -->
        
        <div class="col-md-6">
            <div class="card card-custom">
                <i class="fas fa-coins icon icon-royalty"></i>
                <div>
                    @foreach($pendapatanBulanan as $bulan => $data)
                        @if($bulan === $currentMonth) <!-- Hanya tampilkan royalti untuk bulan saat ini -->
                            <h5 class="card-title">{{ \Carbon\Carbon::parse($bulan)->format('F Y') }}</h5>
                            <h5 class="card-title">Total Royalti Yang Harus Dibayarkan</h5>
                            <p class="card-value text-royalty">Rp {{ number_format($data['total_royalti'], 0, ',', '.') }}</p>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>
      
    </div>

   <!-- Tabel Royalti per Penulis per Bulan -->
<div class="card mt-5">
    <div class="card-body">
        <h3>Royalti per Penulis per Bulan</h3>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Nama Penulis</th>
                        <th>Bulan</th>
                        <th>Jumlah Royalti</th>
                    </tr>
                </thead>
                <tbody>
                    @php $number = 1; @endphp
                    @foreach($royaltiPerPenulisPerBulan as $penulis => $bulanData)
                        @foreach($bulanData as $bulan => $royaltiBulan)
                        <tr>
                            <td>{{ $number++ }}</td> <!-- Menggunakan $loop->parent->iteration -->
                            <td>{{ $penulis }}</td>
                            <td>{{ \Carbon\Carbon::parse($bulan)->format('F Y') }}</td>
                            <td>Rp {{ number_format($royaltiBulan, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



    <!-- Tabel Royalti per Penulis -->
    <div class="card mt-5">
        <div class="card-body">
            <h3>Royalti per Penulis</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Penulis</th>
                            <th>Jumlah Royalti</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($royaltiPerPenulis as $penulis => $totalRoyaltiPenulis)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $penulis }}</td>
                            <td>Rp {{ number_format($totalRoyaltiPenulis, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Tabel Transaksi yang Berhasil -->
    <div class="card" style="margin-top: 2em">
        <div class="card-body">
            <h3>Transaksi Berhasil</h3>
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="thead-dark">
                        <tr>
                            <th>No</th>
                            <th>Tanggal Transaksi</th>
                            <th>Judul Ebook</th>
                            <th>Persentase Royalti</th>
                            <th>Nama Pengguna</th>
                            <th>Email Pengguna</th>
                            <th>Total Harga</th>
                            <th>Jumlah Beli 1 Bulan</th>
                            <th>Jumlah Beli 12 Bulan</th>
                            <th>Jumlah Beli Permanen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $index => $transaksi)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $transaksi->created_at->format('d-m-Y H:i:s') }}</td>
                            <td>{{ $transaksi->ebook->judul }}</td>
                            <td>{{ $transaksi->ebook->persentase_royalti }}%</td>
                            <td>{{ $transaksi->user->nama_pembaca ?? $transaksi->user->nama_pelanggan }}</td>
                            <td>{{ $transaksi->user->email_pembaca ?? $transaksi->user->email_pelanggan }}</td>
                            <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                            <td>{{ $transaksi->jumlah_1_bulan }}</td>
                            <td>{{ $transaksi->jumlah_12_bulan }}</td>
                            <td>{{ $transaksi->jumlah_permanen }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-center mt-4">
                {{ $transaksis->onEachSide(1)->links('pagination::bootstrap-4') }}
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
@endsection
