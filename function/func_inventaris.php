<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function showData($urutkan = 'stok') {
    global $conn;

    if ($urutkan === 'id') {
        $query = "SELECT * FROM inventaris ORDER BY id_inventaris";
    } else {
        $query = "SELECT * FROM inventaris ORDER BY stok DESC";
    }

    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'kode' => str_pad((string) $row['id_inventaris'], 3, '0', STR_PAD_LEFT),
            'nama' => $row['nama_barang'],
            'kategori' => 'Umum',
            'stok' => $row['stok'],
            'satuan' => $row['satuan'],
            'kondisi' => $row['kondisi'] === 'baik' ? 'Baik' : 'Rusak',
            'aksi' => $row['stok'] == 0 ? 'Stok Habis' : 'Pilih untuk Permintaan'
        ];
    }

    return $data;
}

function showAnggota($urutkan = 'stok') {
    global $conn;

    if ($urutkan === 'id') {
        $query = "SELECT * FROM inventaris ORDER BY id_inventaris";
    } else {
        $query = "SELECT * FROM inventaris ORDER BY stok DESC";
    }

    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'kode' => str_pad((string) $row['id_inventaris'], 3, '0', STR_PAD_LEFT),
            'nama' => $row['nama_barang'],
            'kategori' => 'Umum',
            'stok' => $row['stok'],
            'satuan' => $row['satuan'],
            'kondisi' => $row['kondisi'] === 'baik' ? 'Baik' : 'Rusak',
            'aksi' => $row['stok'] == 0 ? 'Stok Kosong' : 'Pilih untuk Permintaan'
        ];
    }

    return $data;
}

function showAdmin() {
    global $conn;

    $query = "SELECT i.id_inventaris,
                    i.nama_barang,
                    i.stok,
                    i.satuan,
                    i.kondisi
            FROM inventaris i
            ORDER BY i.id_inventaris";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = [
            'id' => $row['id_inventaris'],
            'kode' => str_pad((string) $row['id_inventaris'], 3, '0', STR_PAD_LEFT),
            'nama' => $row['nama_barang'],
            'stok' => $row['stok'],
            'satuan' => $row['satuan'],
            'kondisi' => $row['kondisi'] === 'baik' ? 'Baik' : 'Rusak'
        ];
    }

    return $data;
}

function getBarang($id) {
    global $conn;

    $query = "SELECT * FROM inventaris WHERE id_inventaris = $id LIMIT 1";
    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

function tambahBarang($conn, $post) {
    global $conn;

    $nama = $post['nama_barang'];
    $stok = $post['stok'];
    $satuan = $post['satuan'];
    $kondisi = $post['kondisi'];

    $query = "INSERT INTO inventaris(nama_barang, stok, satuan, kondisi) 
            VALUES ('$nama', $stok, '$satuan', '$kondisi')";
    mysqli_query($conn, $query);

    return mysqli_insert_id($conn);
}

function editBarang($conn, $post) {
    global $conn;

    $id = $post['id'];
    $nama = $post['nama_barang'];
    $stok = $post['stok'];
    $satuan = $post['satuan'];
    $kondisi = $post['kondisi'];

    $query = "UPDATE inventaris 
            SET nama_barang = '$nama', stok = $stok, satuan = '$satuan', kondisi = '$kondisi' 
            WHERE id_inventaris = $id";
    return mysqli_query($conn, $query);
}

function hapusBarang($conn, $id) {
    global $conn;

    mysqli_query($conn, "UPDATE detail_permintaan 
            SET id_inventaris = NULL 
            WHERE id_inventaris = $id");

    $query = "DELETE FROM inventaris WHERE id_inventaris = $id";
    return mysqli_query($conn, $query);
}

?>