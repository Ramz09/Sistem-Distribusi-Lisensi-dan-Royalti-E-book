@extends('layouts.layoutdashboardpembaca')

@section('title', 'Detail Item')

@section('custom-css')
    <style>
        html, body {
            height: 100%;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .main-content {
            flex: 1;
        }

        body {
            background: linear-gradient(135deg, #f4f7f9 30%, #dfe3e6 100%);
            font-family: 'Poppins', sans-serif;
            color: #343a40;
            line-height: 1.6;
        }

        .ebook-container {
            background-color: #ffffff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 900px;
            margin: 60px auto;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 1s ease-out forwards;
            transition: all 0.3s ease-in-out;
        }

        .ebook-container:hover {
            transform: translateY(0);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.15);
        }

        @keyframes fadeInUp {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .header-hero {
            background: url('your-image-url.jpg') no-repeat center center/cover;
            color: white;
            padding: 80px 20px;
            text-align: center;
            border-radius: 20px;
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
        }

        .header-hero h1 {
            font-size: 3.5rem;
            margin-bottom: 20px;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .header-hero p {
            font-size: 1.5rem;
            margin-bottom: 40px;
            line-height: 1.4;
        }

        .ebook-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 20px;
            color: #212529;
            letter-spacing: 1px;
            text-align: center;
        }

        .ebook-info {
            text-align: center;
            margin-bottom: 30px;
        }

        .ebook-info p {
            margin-bottom: 10px;
            font-size: 1.2rem;
            color: #495057;
        }

        .price-list {
            display: flex;
            justify-content: space-around;
            margin-bottom: 30px;
        }

        .price-item {
            background-color: #f8f9fa;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
            width: 30%;
            text-align: center;
        }

        .price-item:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }

        .price-item p {
            font-size: 1.3rem;
            margin: 15px 0;
            color: #212529;
        }

        .price-item input {
            width: 60px;
            text-align: center;
            border: 1px solid #ced4da;
            border-radius: 8px;
            padding: 5px;
            font-size: 1rem;
            color: #495057;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease-in-out;
        }

        .price-item input:hover, .price-item input:focus {
            border-color: #007bff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        .total-price {
            font-size: 2.2rem;
            font-weight: bold;
            margin-top: 30px;
            color: #dc3545;
            text-align: center;
        }

        .btn-primary {
            padding: 15px 30px;
            font-size: 1.25rem;
            margin-top: 20px;
            border-radius: 8px;
            border: 2px solid #fff;
            transition: background-color 0.3s ease-in-out, transform 0.3s ease;
            background-color: #343a40;
            color: #fff;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            display: block;
            width: 100%;
            text-align: center;
        }

        .btn-primary:hover {
            background-color: #343a40;
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .sinopsis-title {
            font-size: 1.8rem;
            font-weight: bold;
            margin-top: 30px;
            color: #343a40;
            text-align: center;
        }

        .sinopsis-content {
            font-size: 1.1rem;
            color: #6c757d;
            line-height: 1.8;
            text-align: justify;
        }

        /* Modal styles */
        .modal {
            display: none; 
            position: fixed; 
            z-index: 1000; 
            padding-top: 100px; 
            left: 0;
            top: 0;
            width: 100%; 
            height: 100%; 
            overflow: auto; 
            background-color: rgba(0,0,0,0.4); 
        }

        .modal-content {
            background-color: #fff;
            margin: auto;
            padding: 40px;
            border-radius: 10px;
            width: 50%;
            text-align: center;
            position: relative;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .close {
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 30px;
            color: #aaa;
            cursor: pointer;
        }

        .close:hover {
            color: #000;
        }

        .file-upload {
            width: 100px;
            height: 100px;
            border: 2px dashed #ddd;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 20px auto;
            border-radius: 50%;
            cursor: pointer;
        }

        .file-upload:hover {
            background-color: #f0f0f0;
        }

        .file-upload i {
            font-size: 50px;
            color: #888;
        }

        .file-preview {
            margin-top: 10px;
            font-size: 1rem;
            color: #343a40;
            text-align: center;
        }

    </style>
@endsection

@section('content')
<div class="ebook-container">
    <div class="row">
        <div class="col-md-5">
            <div class="ebook-image">
                <img src="{{ asset('storage/' . $ebook->cover) }}" alt="{{ $ebook->judul }}" class="img-fluid">
            </div>
        </div>
        <div class="col-md-7">
            <h1 class="ebook-title">{{ $ebook->judul }}</h1>
            <div class="ebook-info">
                <p><strong>Tahun Terbit:</strong> {{ $ebook->tahun_terbit }}</p>
                <p><strong>Penulis:</strong> {{ $ebook->penulis->namapenulis }}</p>
                <p><strong>Penerbit:</strong> {{ $ebook->penerbit->nama_penerbit }}</p>
            </div>

            <div class="price-list">
                <div class="price-item">
                    <p><strong>Harga 1 Bulan: (Jumlah Lisensi)</strong> <br>Rp {{ number_format($ebook->harga_1_bulan, 0, ',', '.') }}</p>
                    <input type="number" id="qty1" class="form-control d-inline-block" value="0" min="0" data-price="{{ $ebook->harga_1_bulan }}">
                </div>
                <div class="price-item">
                    <p><strong>Harga 12 Bulan: (Jumlah Lisensi)</strong> <br>Rp {{ number_format($ebook->harga_12_bulan, 0, ',', '.') }}</p>
                    <input type="number" id="qty12" class="form-control d-inline-block" value="0" min="0" data-price="{{ $ebook->harga_12_bulan }}">
                </div>
                <div class="price-item">
                    <p><strong>Harga Permanen: (Jumlah Lisensi)</strong> <br>Rp {{ number_format($ebook->harga_permanen, 0, ',', '.') }}</p>
                    <input type="number" id="qtyP" class="form-control d-inline-block" value="0" min="0" data-price="{{ $ebook->harga_permanen }}">
                </div>
            </div>

            <p class="sinopsis-title">Sinopsis:</p>
            <p class="sinopsis-content">{{ $ebook->sinopsis }}</p>

            <div class="total-price">
                Total Harga: Rp <span id="totalPrice">0</span>
            </div>
            <button class="btn btn-primary mt-3" id="buyNowBtn">Beli Sekarang</button>
        </div>
    </div>
</div>

<!-- Modal -->
<div id="paymentModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Upload Bukti Pembayaran</h2>
        <p>Total Harga: Rp <span id="modalTotalPrice">0</span></p>
        <form id="paymentForm" enctype="multipart/form-data">
            @csrf  <!-- Laravel CSRF Protection -->
            <label for="fileUpload" class="file-upload">
                <i class="fas fa-plus"></i>
            </label>
            <input type="file" id="fileUpload" name="bukti_pembayaran" accept=".pdf, .jpg, .png" style="display:none">

            <!-- Preview nama file yang diunggah -->
            <div class="file-preview" id="filePreview">Tidak ada file yang diunggah</div>

            <!-- Hidden inputs for quantities -->
            <input type="hidden" name="qty1" id="hiddenQty1">
            <input type="hidden" name="qty12" id="hiddenQty12">
            <input type="hidden" name="qtyP" id="hiddenQtyP">

            <!-- Tombol Submit -->
            <button type="button" class="btn btn-primary mt-3" id="submitPayment">Submit Bukti Pembayaran</button>
        </form>
    </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Function to calculate total price
    function calculateTotal() {
        let qty1 = document.getElementById('qty1').value;
        let qty12 = document.getElementById('qty12').value;
        let qtyP = document.getElementById('qtyP').value;

        let price1 = document.getElementById('qty1').dataset.price;
        let price12 = document.getElementById('qty12').dataset.price;
        let priceP = document.getElementById('qtyP').dataset.price;

        let totalPrice = (qty1 * price1) + (qty12 * price12) + (qtyP * priceP);
        document.getElementById('totalPrice').innerText = totalPrice.toLocaleString();
    }

    // Initial calculation
    calculateTotal();

    // Attach events to input changes
    document.getElementById('qty1').addEventListener('input', calculateTotal);
    document.getElementById('qty12').addEventListener('input', calculateTotal);
    document.getElementById('qtyP').addEventListener('input', calculateTotal);

    // Elements
    const buyNowBtn = document.getElementById('buyNowBtn');
    const modal = document.getElementById('paymentModal');
    const closeBtn = document.getElementsByClassName('close')[0];
    const modalTotalPrice = document.getElementById('modalTotalPrice');
    const fileUpload = document.getElementById('fileUpload');
    const filePreview = document.getElementById('filePreview');

    // Show modal and set the total price
    buyNowBtn.addEventListener('click', function() {
        let totalPrice = document.getElementById('totalPrice').innerText;
        modalTotalPrice.innerText = totalPrice;
        modal.style.display = 'block';
    });

    // Close modal and trigger Sweet Alert when close button is clicked
    closeBtn.addEventListener('click', function() {
        modal.style.display = 'none';
        Swal.fire({
            icon: 'warning',
            title: 'Pembayaran Dibatalkan',
            text: 'Anda telah membatalkan pembayaran.',
        });
    });

    // Close modal and trigger Sweet Alert when clicking outside of modal content
    window.onclick = function(event) {
        if (event.target === modal) {
            modal.style.display = 'none';
            Swal.fire({
                icon: 'warning',
                title: 'Pembayaran Dibatalkan',
                text: 'Anda telah membatalkan pembayaran.',
            });
        }
    };

    // Handle file upload click
    // document.querySelector('.file-upload').addEventListener('click', function() {
    //     fileUpload.click();
    // });

    // Handle file upload change and display file name
    fileUpload.addEventListener('change', function() {
        if (fileUpload.files.length > 0) {
            const fileName = fileUpload.files[0].name;
            filePreview.innerText = 'File diunggah: ' + fileName;
            Swal.fire({
                icon: 'success',
                title: 'File Ditambahkan',
                text: 'Anda telah menambahkan bukti pembayaran.',
            });
        } else {
            filePreview.innerText = 'Tidak ada file yang diunggah';
        }
    });

    // Handle submit button click
    document.getElementById('submitPayment').addEventListener('click', function() {
    let fileUpload = document.getElementById('fileUpload');
    let formData = new FormData();
    
    // Set nilai qty dan file ke dalam FormData
    formData.append('qty1', document.getElementById('qty1').value);
    formData.append('qty12', document.getElementById('qty12').value);
    formData.append('qtyP', document.getElementById('qtyP').value);
    formData.append('bukti_pembayaran', fileUpload.files[0]);

    let ebookId = '{{ $ebook->id }}'; // Dapatkan ID ebook dari server-side

    // Buat request AJAX untuk submit form
    fetch(`/submit-payment-pembaca/${ebookId}`, {
        method: 'POST',
        body: formData,
        headers: {
            'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Swal.fire({
                icon: 'success',
                title: 'Pembayaran Terkirim',
                text: 'Bukti pembayaran Anda telah berhasil dikirim.',
            });
            modal.style.display = 'none'; // Tutup modal setelah submit
        } else {
            Swal.fire({
                icon: 'error',
                title: 'Gagal Mengirim',
                text: 'Terdapat masalah saat mengirimkan bukti pembayaran.',
            });
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Gagal Mengirim',
            text: 'Terjadi kesalahan saat mengirim data.',
        });
    });
});
</script>
@endsection
