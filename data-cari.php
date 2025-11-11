<?php
include_once 'config/class-barang.php';
$barang = new Barang();
$kataKunci = '';

// Mengecek apakah parameter GET 'search' ada
if (isset($_GET['search'])) {
    $kataKunci = $_GET['search'];
    // Panggil method searchBarang dari class Barang
    $cariBarang = $barang->searchBarang($kataKunci);
}
?>
<!doctype html>
<html lang="en">
<head>
    <?php include 'template/header.php'; ?>
</head>

<body class="layout-fixed fixed-header fixed-footer sidebar-expand-lg sidebar-open bg-body-tertiary">
    <div class="app-wrapper">

        <?php include 'template/navbar.php'; ?>
        <?php include 'template/sidebar.php'; ?>

        <main class="app-main">
            <div class="app-content-header">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="mb-0">Cari Barang</h3>
                        </div>
                        <div class="col-sm-6">
                            <ol class="breadcrumb float-sm-end">
                                <li class="breadcrumb-item"><a href="index.php">Beranda</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Cari Data Barang</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <div class="app-content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <!-- Form Pencarian -->
                            <div class="card mb-3">
                                <div class="card-header">
                                    <h3 class="card-title">Pencarian Barang</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <form action="data-search-barang.php" method="GET">
                                        <div class="mb-3">
                                            <label for="search" class="form-label">Masukkan Kode atau Nama Barang</label>
                                            <input type="text" class="form-control" id="search" name="search" placeholder="Cari berdasarkan Kode atau Nama Barang" value="<?php echo htmlspecialchars($kataKunci); ?>" required>
                                        </div>
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-search-heart-fill"></i> Cari</button>
                                    </form>
                                </div>
                            </div>

                            <!-- Hasil Pencarian -->
                            <div class="card">
                                <div class="card-header">
                                    <h3 class="card-title">Hasil Pencarian Barang</h3>
                                    <div class="card-tools">
                                        <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse" title="Collapse">
                                            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                                            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <?php
                                    if (isset($_GET['search'])) {
                                        if (!empty($cariBarang) && count($cariBarang) > 0) {
                                            echo '<table class="table table-striped" role="table">
                                                <thead>
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Kode Barang</th>
                                                        <th>Nama Barang</th>
                                                        <th>Kategori</th>
                                                        <th>Jumlah</th>
                                                        <th>Harga</th>
                                                        <th>Keterangan</th>
                                                        <th class="text-center">Aksi</th>
                                                    </tr>
                                                </thead>
                                                <tbody>';
                                            foreach ($cariBarang as $index => $row) {
                                                echo '<tr class="align-middle">
                                                    <td>' . ($index + 1) . '</td>
                                                    <td>' . htmlspecialchars($row['kode']) . '</td>
                                                    <td>' . htmlspecialchars($row['nama']) . '</td>
                                                    <td>' . htmlspecialchars($row['kategori']) . '</td>
                                                    <td>' . htmlspecialchars($row['jumlah']) . '</td>
                                                    <td>Rp ' . number_format($row['harga'], 0, ',', '.') . '</td>
                                                    <td>' . htmlspecialchars($row['keterangan']) . '</td>
                                                    <td class="text-center">
                                                        <button type="button" class="btn btn-sm btn-warning me-1" onclick="window.location.href=\'barang-edit.php?id=' . $row['id'] . '\'"><i class="bi bi-pencil-fill"></i> Edit</button>
                                                        <button type="button" class="btn btn-sm btn-danger" onclick="if(confirm(\'Yakin ingin menghapus data barang ini?\')){window.location.href=\'proses/delete-barang.php?id=' . $row['id'] . '\'}"><i class="bi bi-trash-fill"></i> Hapus</button>
                                                    </td>
                                                </tr>';
                                            }
                                            echo '</tbody></table>';
                                        } else {
                                            echo '<div class="alert alert-warning" role="alert">
                                                Tidak ditemukan data barang dengan kata kunci "<strong>' . htmlspecialchars($kataKunci) . '</strong>".
                                                </div>';
                                        }
                                    } else {
                                        echo '<div class="alert alert-info" role="alert">
                                            Silakan masukkan kata kunci pencarian di atas untuk mencari data barang.
                                            </div>';
                                    }
                                    ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include 'template/footer.php'; ?>
    </div>

    <?php include 'template/script.php'; ?>
</body>
</html>
