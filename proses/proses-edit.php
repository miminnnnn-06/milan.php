<?php

// Memasukkan file class-barang.php untuk mengakses class Barang
include_once '../config/class-barang.php';

// Membuat objek dari class Barang
$barang = new Barang();

// Mengambil data barang dari form edit menggunakan metode POST dan menyimpannya dalam array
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
$edit = $barang->updateBarang($dataBarang);

// Mengecek apakah proses edit berhasil atau tidak
if($edit){
    // Jika berhasil, redirect ke halaman data-list-barang.php dengan status editsuccess
    header("Location: ../data-list-barang.php?status=editsuccess");
} else {
    // Jika gagal, redirect ke halaman barang-edit.php dengan status failed dan membawa id barang
    header("Location: ../barang-edit.php?id=" . $dataBarang['id'] . "&status=failed");
}

?>
