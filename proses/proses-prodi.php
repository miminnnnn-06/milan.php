<?php

// Memasukkan file class-master.php untuk mengakses class MasterData
include '../config/class-master.php';

// Membuat objek dari class MasterData
$master = new MasterData();

// Mengecek aksi yang dilakukan berdasarkan parameter GET 'aksi'
if ($_GET['aksi'] == 'inputBarang') {

    // Mengambil data barang dari form input menggunakan metode POST dan menyimpannya dalam array
    $dataBarang = [
        'kode' => $_POST['kode'],
        'nama' => $_POST['nama'],
        'kategori' => $_POST['kategori'],
        'jumlah' => $_POST['jumlah'],
        'harga' => $_POST['harga'],
        'keterangan' => $_POST['keterangan']
    ];

    // Memanggil method inputBarang untuk memasukkan data barang
    $input = $master->inputBarang($dataBarang);

    if ($input) {
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status inputsuccess
        header("Location: ../master-barang-list.php?status=inputsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-input.php dengan status failed
        header("Location: ../master-barang-input.php?status=failed");
    }

} elseif ($_GET['aksi'] == 'updateBarang') {

    // Mengambil data barang dari form edit menggunakan metode POST
    $dataBarang = [
        'id' => $_POST['id'],
        'kode' => $_POST['kode'],
        'nama' => $_POST['nama'],
        'kategori' => $_POST['kategori'],
        'jumlah' => $_POST['jumlah'],
        'harga' => $_POST['harga'],
        'keterangan' => $_POST['keterangan']
    ];

    // Memanggil method updateBarang untuk mengupdate data barang
    $update = $master->updateBarang($dataBarang);

    if ($update) {
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status editsuccess
        header("Location: ../master-barang-list.php?status=editsuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-edit.php dengan status failed
        header("Location: ../master-barang-edit.php?id=" . $dataBarang['id'] . "&status=failed");
    }

} elseif ($_GET['aksi'] == 'deleteBarang') {

    // Mengambil id barang dari parameter GET
    $id = $_GET['id'];

    // Memanggil method deleteBarang untuk menghapus data barang berdasarkan id
    $delete = $master->deleteBarang($id);

    if ($delete) {
        // Jika berhasil, redirect ke halaman master-barang-list.php dengan status deletesuccess
        header("Location: ../master-barang-list.php?status=deletesuccess");
    } else {
        // Jika gagal, redirect ke halaman master-barang-list.php dengan status deletefailed
        header("Location: ../master-barang-list.php?status=deletefailed");
    }

}

?>
