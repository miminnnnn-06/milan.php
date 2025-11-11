<?php
include 'koneksi.php';

// Ambil keyword pencarian dan filter kategori
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : '';
$kategori = isset($_GET['kategori']) ? mysqli_real_escape_string($conn, $_GET['kategori']) : '';

// Buat query
$sql = "SELECT * FROM barang WHERE 1=1";

if ($search != '') {
    $sql .= " AND (kode_barang LIKE '%$search%' OR nama_barang LIKE '%$search%')";
}

if ($kategori != '') {
    $sql .= " AND kategori='$kategori'";
}

$sql .= " ORDER BY id DESC";
$query = mysqli_query($conn, $sql);

// Ambil daftar kategori untuk filter
$kategoriQuery = mysqli_query($conn, "SELECT DISTINCT kategori FROM barang ORDER BY kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; padding-top: 40px; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { max-width: 950px; }
        .card { border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
        .btn-custom { border-radius: 8px; }
        table th, table td { vertical-align: middle !important; }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4 text-center"><i class="bi bi-card-list"></i> Daftar Barang</h3>

    <div class="card p-4 mb-4">

        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap">
            <form class="d-flex mb-2" method="GET" action="">
                <input type="text" name="search" class="form-control me-2" placeholder="Cari kode atau nama barang" value="<?php echo htmlspecialchars($search); ?>">
                <button type="submit" class="btn btn-primary btn-custom"><i class="bi bi-search"></i> Cari</button>
            </form>

            <form method="GET" class="d-flex mb-2">
                <select name="kategori" class="form-select me-2">
                    <option value="">Filter Kategori</option>
                    <?php while($k = mysqli_fetch_assoc($kategoriQuery)): ?>
                        <option value="<?php echo $k['kategori']; ?>" <?php if($kategori == $k['kategori']) echo 'selected'; ?>>
                            <?php echo $k['kategori']; ?>
                        </option>
                    <?php endwhile; ?>
                </select>
                <button type="submit" class="btn btn-info btn-custom"><i class="bi bi-funnel"></i> Filter</button>
            </form>

            <a href="data-input.php" class="btn btn-success btn-custom mb-2"><i class="bi bi-plus-circle"></i> Tambah Barang</a>
        </div>

        <table class="table table-bordered table-striped table-hover">
            <thead class="table-primary">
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
                if(mysqli_num_rows($query) > 0):
                    while($row = mysqli_fetch_assoc($query)):
                ?>
                <tr>
                    <td><?php echo $no++; ?></td>
                    <td><?php echo htmlspecialchars($row['kode_barang']); ?></td>
                    <td><?php echo htmlspecialchars($row['nama_barang']); ?></td>
                    <td><?php echo htmlspecialchars($row['kategori']); ?></td>
                    <td><?php echo htmlspecialchars($row['jumlah']); ?></td>
                    <td><?php echo number_format($row['harga'],0,',','.'); ?></td>
                    <td><?php echo htmlspecialchars($row['keterangan']); ?></td>
                    <td>
                        <a href="data-edit.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning btn-custom mb-1"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="script.php?hapus=<?php echo $row['id']; ?>" class="btn btn-sm btn-danger btn-custom mb-1" onclick="return confirm('Yakin ingin menghapus data ini?')"><i class="bi bi-trash"></i> Hapus</a>
                    </td>
                </tr>
                <?php
                    endwhile;
                else:
                ?>
                <tr>
                    <td colspan="8" class="text-center">Data tidak ditemukan!</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
