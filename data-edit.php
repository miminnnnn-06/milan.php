<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 40px;
        }
        .container {
            max-width: 900px;
        }
        .table thead {
            background-color: #0d6efd;
            color: white;
        }
        .btn-custom {
            border-radius: 8px;
        }
        footer {
            text-align: center;
            color: #6c757d;
            margin-top: 30px;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4 text-center"><i class="bi bi-box-seam"></i> Daftar Data Barang</h3>

    <div class="mb-3 text-end">
        <a href="data-input.php" class="btn btn-primary btn-custom">
            <i class="bi bi-plus-circle"></i> Input Barang Baru
        </a>
    </div>

    <table class="table table-striped table-hover shadow-sm">
        <thead>
            <tr>
                <th>#</th>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Jumlah</th>
                <th>Harga (Rp)</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
        <?php 
        $no = 1;
        $query = mysqli_query($conn, "SELECT * FROM barang ORDER BY created_at DESC");
        if (mysqli_num_rows($query) > 0) {
            while ($row = mysqli_fetch_assoc($query)) {
                echo "<tr>";
                echo "<td>".$no++."</td>";
                echo "<td>".htmlspecialchars($row['kode_barang'])."</td>";
                echo "<td>".htmlspecialchars($row['nama_barang'])."</td>";
                echo "<td>".htmlspecialchars($row['kategori'])."</td>";
                echo "<td>".htmlspecialchars($row['jumlah'])."</td>";
                echo "<td>Rp ".number_format($row['harga'], 0, ',', '.')."</td>";
                echo "<td>".htmlspecialchars($row['keterangan'])."</td>";
                echo "<td>
                        <a href='data-edit.php?id=".$row['id']."' class='btn btn-sm btn-warning btn-custom' title='Edit'>
                            <i class='bi bi-pencil'></i>
                        </a>
                        <a href='data-delete.php?id=".$row['id']."' onclick='return confirm(\"Yakin ingin menghapus data ini?\")' class='btn btn-sm btn-danger btn-custom' title='Hapus'>
                            <i class='bi bi-trash'></i>
                        </a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='8' class='text-center'>Data barang belum tersedia.</td></tr>";
        }
        ?>
        </tbody>
    </table>
</div>

<footer>
    <hr />
    <p>© 2025 @MILANJEMADU - Aplikasi Sistem Data Barang</p>
</footer>

</body>
</html>
