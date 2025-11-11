<?php

// Memasukkan file class-barang.php untuk mengakses class Barang
include '../config/class-barang.php';

// Membuat objek dari class Barang
$barang = new Barang();

// Mengambil data barang dari form input menggunakan metode POST dan menyimpannya dalam array
$dataBarang = [
    'kode' => $_POST['kode'],
    'nama' => $_POST['nama'],
    'kategori' => $_POST['kategori'],
    'jumlah' => $_POST['jumlah'],
    'harga' => $_POST['harga'],
    'keterangan' => $_POST['keterangan']
];

// Memanggil method inputBarang untuk memasukkan data barang dengan parameter array $dataBarang
$input = $barang->inputBarang($dataBarang);

// Mengecek apakah proses input berhasil atau tidak - true/false
if($input){
    // Jika berhasil, redirect ke halaman data-list-barang.php dengan status inputsuccess
    header("Location: ../data-list-barang.php?status=inputsuccess");
} else {
    // Jika gagal, redirect ke halaman barang-input.php dengan status failed
    header("Location: ../barang-input.php?status=failed");
}

?>
