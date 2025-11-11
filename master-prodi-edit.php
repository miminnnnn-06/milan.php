<?php
include 'koneksi.php';

// Ambil ID barang dari URL
if (!isset($_GET['id'])) {
    header("Location: data-list.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id'");

if (mysqli_num_rows($query) == 0) {
    echo "Data barang tidak ditemukan!";
    exit;
}

$data = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 40px;
        }
        .container {
            max-width: 700px;
        }
        .card {
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .btn-custom {
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h3 class="mb-4 text-center"><i class="bi bi-pencil-square"></i> Edit Data Barang</h3>

    <div class="card p-4 mb-4">
        <form method="POST" action="script.php">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control" value="<?php echo htmlspecialchars($data['kode_barang']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control" value="<?php echo htmlspecialchars($data['nama_barang']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?php echo htmlspecialchars($data['kategori']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Jumlah</label>
                <input type="number" name="jumlah" class="form-control" value="<?php echo htmlspecialchars($data['jumlah']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga (Rp)</label>
                <input type="number" name="harga" class="form-control" value="<?php echo htmlspecialchars($data['harga']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" class="form-control" rows="3"><?php echo htmlspecialchars($data['keterangan']); ?></textarea>
            </div>

            <div class="text-end">
                <a href="data-list.php" class="btn btn-secondary btn-custom"><i class="bi bi-arrow-left"></i> Kembali</a>
                <button type="submit" name="simpan" class="btn btn-primary btn-custom"><i class="bi bi-save"></i> Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

</body>
</html>
