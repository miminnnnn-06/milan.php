<?php
// Memasukkan file class-barang.php untuk mengakses class Barang
include_once '../config/class-barang.php';

// Membuat objek dari class Barang
$barang = new Barang();

// Mengambil id barang dari parameter GET
$id = $_GET['id'];

// Memanggil method deleteBarang untuk menghapus data barang berdasarkan id
$delete = $barang->deleteBarang($id);

// Mengecek apakah proses delete berhasil atau tidak
if ($delete) {
    // Jika berhasil, redirect ke halaman data-barang.php dengan status deletesuccess
    header("Location: ../data-barang.php?status=deletesuccess");
} else {
    // Jika gagal, redirect ke halaman data-barang.php dengan status deletefailed
    header("Location: ../data-barang.php?status=deletefailed");
} 
?>
