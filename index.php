
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📦 APLIKASI DATA BARANG</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #e3f2fd, #ffffff);
            min-height: 100vh;
            font-family: 'Segoe UI', sans-serif;
        }
        .hero-section {
            text-align: center;
            padding: 60px 20px;
        }
        .hero-section h1 {
            font-weight: 700;
            color: #0d47a1;
        }
        .hero-section p {
            color: #555;
            font-size: 1.1rem;
            max-width: 700px;
            margin: 15px auto;
        }
        .menu-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .menu-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.15);
        }
        .menu-icon {
            font-size: 3rem;
            color: white;
            background: #1976d2;
            width: 80px;
            height: 80px;
            line-height: 80px;
            border-radius: 50%;
            margin: 0 auto 15px;
        }
        .btn-custom {
            border-radius: 10px;
            font-weight: 500;
            letter-spacing: 0.5px;
        }
        footer {
            text-align: center;
            padding: 20px;
            color: #888;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    <!-- Hero Section -->
    <div class="hero-section">
        <h1>📦 APLIKASI DATA BARANG</h1>
        <p>
            Selamat datang di <b>Aplikasi Sistem Data Barang</b>.<br>
            Kelola data barang Anda secara efisien, cepat, dan terorganisir dengan tampilan yang modern dan user-friendly.
        </p>
    </div>

    <!-- Menu Section -->
    <div class="container mb-5">
        <div class="row justify-content-center g-4">

            <!-- Input Data Barang -->
            <div class="col-md-4">
                <div class="card text-center menu-card p-4">
                    <div class="menu-icon bg-primary">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h5 class="mb-3 text-primary">Input Data Barang</h5>
                    <p class="text-muted">Tambahkan data barang baru dengan mudah ke dalam sistem.</p>
                    <a href="data-input.php" class="btn btn-primary btn-custom mt-2">Masuk</a>
                </div>
            </div>

            <!-- Lihat Daftar Barang -->
            <div class="col-md-4">
                <div class="card text-center menu-card p-4">
                    <div class="menu-icon bg-success">
                        <i class="bi bi-box-seam"></i>
                    </div>
                    <h5 class="mb-3 text-success">Lihat Daftar Barang</h5>
                    <p class="text-muted">Lihat seluruh daftar barang yang telah terdaftar dalam sistem.</p>
                    <a href="data-list.php" class="btn btn-success btn-custom mt-2">Lihat Data</a>
                </div>
            </div>

            <!-- Cari Barang -->
            <div class="col-md-4">
                <div class="card text-center menu-card p-4">
                    <div class="menu-icon bg-warning">
                        <i class="bi bi-search text-dark"></i>
                    </div>
                    <h5 class="mb-3 text-warning">Cari Barang</h5>
                    <p class="text-muted">Temukan barang tertentu dengan cepat menggunakan fitur pencarian.</p>
                    <a href="data-cari.php" class="btn btn-warning text-dark btn-custom mt-2">Cari Sekarang</a>
                </div>
            </div>

        </div>
    </div>

    <!-- Footer -->
    <footer>
        <hr>
        <p>Copyright © 2025 <b>@MILANJEMADU (PROJECT_UTS)</b><br>
        Dibuat dengan ❤️</p>
    </footer>

</body>
</html>
