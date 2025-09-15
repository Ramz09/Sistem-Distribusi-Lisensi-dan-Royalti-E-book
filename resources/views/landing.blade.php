<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            margin: 0;
            padding: 0;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, #ece9e6, #ffffff);
            background-size: cover;
            background-position: center;
            overflow: hidden;
        }

        .container-main {
            position: relative;
            width: 100%;
            max-width: 1200px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
        }


        .login-box {
            background-color: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
            width: 400px;
            padding: 50px 40px;
            z-index: 10;
            text-align: center;
        }


        .ornament {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 250px;
            background: rgba(128, 128, 128, 0.15); /* Mengubah warna menjadi abu-abu */
            clip-path: polygon(0 0, 100% 0, 100% 30%, 0 100%);
        }


        .header-box {
            max-width: 600px;
            background-color: #ffffff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            padding: 40px 30px;
            text-align: left;
            position: relative;
            z-index: 9;
        }

        .header-box h1 {
            font-size: 3rem;
            color: #333;
            font-weight: 700;
            margin-bottom: 20px;
        }

        .header-box p {
            font-size: 1.2rem;
            color: #666;
        }


        .btn-custom {
            background-color: #007bff;
            border: none;
            border-radius: 12px;
            color: white;
            padding: 15px 30px;
            font-size: 18px;
            font-weight: 500;
            transition: all 0.3s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            position: relative;
            overflow: hidden;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .btn-custom:before {
            content: '';
            position: absolute;
            width: 300%;
            height: 300%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            opacity: 0;
            transition: opacity 0.5s, transform 0.5s;
        }

        .btn-custom:hover:before {
            opacity: 1;
            transform: translate(-50%, -50%) scale(0);
        }

        .btn-custom:hover {
            background-color: #0056b3;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.2);
        }

        .btn-custom:focus {
            outline: none;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.5);
        }

        h2 {
            color: #343a40;
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 1.8rem;
        }

        .footer {
            position: absolute;
            bottom: 10px;
            left: 50%;
            transform: translateX(-50%);
            text-align: center;
            color: #666;
            font-size: 14px;
        }

        
        @media (max-width: 992px) {
            .container-main {
        flex-direction: column;
        align-items: center; 
    }
            .header-box h1 {
                font-size: 2.5rem;
            }
            .header-box p {
                font-size: 1rem;
            }
            .header-box {
        margin-bottom: 30px; 
        width: 100%;
        max-width: 600px; 
    }
    .login-box {
        margin-top: 20px; 
    }
            h2 {
                font-size: 1.6rem;
            }
        }

        @media (max-width: 768px) {
            .container-main {
                flex-direction: column;
                text-align: center;
            }

            .header-box {
                margin-bottom: 30px;
                width: 100%;
                max-width: 600px; 
                
            }

            .login-box {
                width: 100%;
                max-width: 400px;
                padding: 30px 20px;
                margin-top: 20px; 
            }

            .btn-custom {
                padding: 10px 20px;
                font-size: 16px;
            }

            h2 {
                font-size: 1.5rem;
            }

            .header-box h1 {
                font-size: 2rem;
            }

            .header-box p {
                font-size: 1rem;
            }
        }

        @media (max-width: 576px) {
            .header-box h1 {
                font-size: 1.8rem;
            }

            .header-box p {
                font-size: 0.9rem;
            }

            h2 {
                font-size: 1.4rem;
            }

            .login-box {
                width: 100%;
                padding: 15px 10px;
            }

            .btn-custom {
                padding: 10px 15px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    
    <div class="ornament"></div>

    <div class="container-main">
        
        <div class="header-box">
            <h1>Sistem Distribusi Lisensi dan Royalti Ebook</h1>
            <p>Mempermudah semua pekerjaan penulis, penerbit, pembaca, dan pelanggan ebook. Mulai dari mengelola penerbitan ebook, pembagian royalti, pembelian dan pembagian lisensi, dan membaca ebook semua bisa di sini!</p>
        </div>

        
        <div class="login-box">
            <h2 class="mb-4">Login Sebagai</h2>
            <div class="d-grid gap-3">
                <button class="btn btn-custom" onclick="window.location.href='{{ route('loginpelanggan') }}'">Pelanggan</button>
                <button class="btn btn-custom" onclick="window.location.href='{{ route('loginpembaca') }}'">Pembaca</button>
                <button class="btn btn-custom" onclick="window.location.href='{{ route('loginpenerbit') }}'">Penerbit</button>
                <button class="btn btn-custom" onclick="window.location.href='{{ route('loginpenulis') }}'">Penulis</button>
            </div>
        </div>
    </div>

    <div class="footer">
        &copy; Sistem Distribusi Lisensi dan Royalti Ebook
    </div>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
