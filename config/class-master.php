<?php

// Memasukkan file konfigurasi database
include_once 'db-config.php';

class MasterBarang extends Database {

    // Method untuk mendapatkan semua data barang
    public function getBarang(){
        $query = "SELECT * FROM tb_barang";
        $result = $this->conn->query($query);
        $barang = [];

        if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
                $barang[] = [
                    'id' => $row['id_barang'],
                    'kode' => $row['kode_barang'],
                    'nama' => $row['nama_barang'],
                    'kategori' => $row['kategori'],
                    'jumlah' => $row['jumlah'],
                    'harga' => $row['harga'],
                    'keterangan' => $row['keterangan']
                ];
            }
        }
        return $barang;
    }

    // Method untuk menambah data barang
    public function inputBarang($data){
        $kode       = $data['kode'];
        $nama       = $data['nama'];
        $kategori   = $data['kategori'];
        $jumlah     = $data['jumlah'];
        $harga      = $data['harga'];
        $keterangan = $data['keterangan'];

        $query = "INSERT INTO tb_barang (kode_barang, nama_barang, kategori, jumlah, harga, keterangan)
                  VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("sssids", $kode, $nama, $kategori, $jumlah, $harga, $keterangan);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Method untuk mendapatkan data barang berdasarkan ID
    public function getUpdateBarang($id){
        $query = "SELECT * FROM tb_barang WHERE id_barang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $barang = null;

        if($result->num_rows > 0){
            $row = $result->fetch_assoc();
            $barang = [
                'id' => $row['id_barang'],
                'kode' => $row['kode_barang'],
                'nama' => $row['nama_barang'],
                'kategori' => $row['kategori'],
                'jumlah' => $row['jumlah'],
                'harga' => $row['harga'],
                'keterangan' => $row['keterangan']
            ];
        }

        $stmt->close();
        return $barang;
    }

    // Method untuk mengedit data barang
    public function updateBarang($data){
        $id         = $data['id'];
        $kode       = $data['kode'];
        $nama       = $data['nama'];
        $kategori   = $data['kategori'];
        $jumlah     = $data['jumlah'];
        $harga      = $data['harga'];
        $keterangan = $data['keterangan'];

        $query = "UPDATE tb_barang 
                  SET kode_barang = ?, nama_barang = ?, kategori = ?, jumlah = ?, harga = ?, keterangan = ?
                  WHERE id_barang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("sssidsi", $kode, $nama, $kategori, $jumlah, $harga, $keterangan, $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Method untuk menghapus data barang
    public function deleteBarang($id){
        $query = "DELETE FROM tb_barang WHERE id_barang = ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return false;

        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    // Method untuk mencari barang berdasarkan kata kunci
    public function searchBarang($kataKunci){
        $like = "%".$kataKunci."%";
        $query = "SELECT * FROM tb_barang WHERE kode_barang LIKE ? OR nama_barang LIKE ? OR kategori LIKE ?";
        $stmt = $this->conn->prepare($query);
        if(!$stmt) return [];

        $stmt->bind_param("sss", $like, $like, $like);
        $stmt->execute();
        $result = $stmt->get_result();
        $barang = [];

        if($result->num_rows > 0){
            while($row = $result->fetch_assoc()) {
                $barang[] = [
                    'id' => $row['id_barang'],
                    'kode' => $row['kode_barang'],
                    'nama' => $row['nama_barang'],
                    'kategori' => $row['kategori'],
                    'jumlah' => $row['jumlah'],
                    'harga' => $row['harga'],
                    'keterangan' => $row['keterangan']
                ];
            }
        }

        $stmt->close();
        return $barang;
    }
}

?>
