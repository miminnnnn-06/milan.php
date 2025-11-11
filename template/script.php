<?php
include 'koneksi.php';

// CEK JIKA FORM INPUT / EDIT DIKIRIM
if (isset($_POST['simpan'])) {

    // Ambil data dari form
    $id = isset($_POST['id']) ? $_POST['id'] : '';
    $kode_barang = mysqli_real_escape_string($conn, $_POST['kode_barang']);
    $nama_barang = mysqli_real_escape_string($conn, $_POST['nama_barang']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $jumlah = mysqli_real_escape_string($conn, $_POST['jumlah']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $keterangan = mysqli_real_escape_string($conn, $_POST['keterangan']);

    // Jika ID ada, berarti EDIT
    if (!empty($id)) {
        $query = "UPDATE barang SET 
                    kode_barang='$kode_barang', 
                    nama_barang='$nama_barang', 
                    kategori='$kategori', 
                    jumlah='$jumlah', 
                    harga='$harga', 
                    keterangan='$keterangan' 
                  WHERE id='$id'";
        $exec = mysqli_query($conn, $query);
        if ($exec) {
            header("Location: data-list.php?pesan=update");
            exit;
        } else {
            echo "Error update: " . mysqli_error($conn);
        }

    } else { // Jika ID kosong, berarti INPUT BARU
        $query = "INSERT INTO barang (kode_barang, nama_barang, kategori, jumlah, harga, keterangan, created_at) 
                  VALUES ('$kode_barang', '$nama_barang', '$kategori', '$jumlah', '$harga', '$keterangan', NOW())";
        $exec = mysqli_query($conn, $query);
        if ($exec) {
            header("Location: data-list.php?pesan=sukses");
            exit;
        } else {
            echo "Error insert: " . mysqli_error($conn);
        }
    }
}

// HAPUS DATA BARANG
if (isset($_GET['hapus'])) {
    $id = mysqli_real_escape_string($conn, $_GET['hapus']);
    $query = "DELETE FROM barang WHERE id='$id'";
    $exec = mysqli_query($conn, $query);
    if ($exec) {
        header("Location: data-list.php?pesan=hapus");
        exit;
    } else {
        echo "Error delete: " . mysqli_error($conn);
    }
}
?>
