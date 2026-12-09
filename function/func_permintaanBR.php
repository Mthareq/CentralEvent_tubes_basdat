<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function showData($divisi = 0) {
    global $conn;

    $where = $divisi > 0 ? " WHERE pb.id_divisi = $divisi" : "";

    $query = "SELECT 
                    pb.id_permintaan,
                    pb.tanggal_permintaan,
                    d.nama_divisi,
                    u.nama AS pembuat,
                    sp.nama_status AS status,
                    CONCAT(dp.nama_barang, ' (', dp.jumlah, ' ', dp.satuan, ')') AS ringkasan,
                    IFNULL(dp.catatan, '-') catatan
            FROM permintaan_barang pb
            LEFT JOIN divisi d ON pb.id_divisi = d.id_divisi
            LEFT JOIN user u ON pb.id_pembuat = u.id_user
            LEFT JOIN status_permintaan sp ON pb.id_status_permintaan = sp.id_status_permintaan
            LEFT JOIN detail_permintaan dp ON dp.id_permintaan = pb.id_permintaan" . $where . "
            ORDER BY pb.id_permintaan DESC";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function showDetail($idPermintaan) {
    global $conn;

    $query = "SELECT dp.id_detail,
                    dp.nama_barang,
                    dp.jumlah,
                    dp.satuan,
                    dp.catatan,
                    i.nama_barang AS nama_inventaris
            FROM detail_permintaan dp
            LEFT JOIN inventaris i ON dp.id_inventaris = i.id_inventaris
            WHERE dp.id_permintaan = $idPermintaan
            ORDER BY dp.id_detail";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function showDivisi() {
    global $conn;

    $query = "SELECT id_divisi, nama_divisi FROM divisi ORDER BY nama_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function showInventaris() {
    global $conn;

    $query = "SELECT id_inventaris, nama_barang, stok, satuan FROM inventaris ORDER BY nama_barang";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function getPermintaan($id) {
    global $conn;

    $query = "SELECT pb.id_permintaan,
                    pb.tanggal_permintaan,
                    (SELECT GROUP_CONCAT(dp.catatan SEPARATOR ', ') FROM detail_permintaan dp WHERE dp.id_permintaan = pb.id_permintaan AND dp.catatan <> '') AS catatan,
                    d.nama_divisi,
                    u.nama AS pembuat,
                    sp.nama_status AS status
            FROM permintaan_barang pb
            LEFT JOIN divisi d ON pb.id_divisi = d.id_divisi
            LEFT JOIN user u ON pb.id_pembuat = u.id_user
            LEFT JOIN status_permintaan sp ON pb.id_status_permintaan = sp.id_status_permintaan
            WHERE pb.id_permintaan = $id LIMIT 1";
    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

function getStatusId($namaStatus) {
    global $conn;

    $query = "SELECT id_status_permintaan 
            FROM status_permintaan 
            WHERE nama_status = '$namaStatus' LIMIT 1";
    $result = mysqli_query($conn, $query);
    $row = mysqli_fetch_assoc($result);

    return $row['id_status_permintaan'] ?? 0;
}

function tambahPermintaan($conn, $post) {
    global $conn;

    $idDivisi = $post['id_divisi'];
    $idPembuat = $_SESSION['user_id'];

    $query = "INSERT INTO permintaan_barang(id_divisi, id_pembuat, id_status_permintaan, tanggal_permintaan) 
            VALUES ($idDivisi, $idPembuat, 1, NOW())";
    mysqli_query($conn, $query);
    $idPermintaan = mysqli_insert_id($conn);

    $nama = $post['nama_barang'][0];
    $idInventaris = $post['id_inventaris'][0];
    $jumlah = $post['jumlah'][0];
    $satuan = $post['satuan'][0];
    $catatan = $post['catatan_item'][0];

    if ($idInventaris == 0) {
        $idInventaris = 'NULL';
    }

    $queryDetail = "INSERT INTO detail_permintaan(id_permintaan, id_inventaris, nama_barang, jumlah, satuan, catatan) 
            VALUES ($idPermintaan, $idInventaris, '$nama', $jumlah, '$satuan', '$catatan')";
    mysqli_query($conn, $queryDetail);

    mysqli_query($conn, "INSERT INTO riwayat_aktivitas(id_user, id_permintaan, aktivitas, nilai_baru, waktu_aktivitas) 
            VALUES ($idPembuat, $idPermintaan, 'Mengajukan permintaan barang $nama', '$jumlah $satuan', NOW())");

    return $idPermintaan;
}

function ubahStatusPermintaan($conn, $post) {
    global $conn;

    $id = $post['id'];
    $status = $post['status'];
    $idUser = $_SESSION['user_id'];

    $idStatus = $status === 'Ditolak' ? 4 : 3;

    $query = "UPDATE permintaan_barang 
            SET id_status_permintaan = $idStatus 
            WHERE id_permintaan = $id";
    mysqli_query($conn, $query);

    mysqli_query($conn, "INSERT INTO riwayat_aktivitas(id_user, id_permintaan, aktivitas, nilai_baru, waktu_aktivitas) 
            VALUES ($idUser, $id, 'Mengubah status permintaan menjadi $status', '$status', NOW())");

    return true;
}

function hapusPermintaanBarang($conn, $id) {
    global $conn;

    $idUser = $_SESSION['user_id'];

    mysqli_query($conn, "INSERT INTO riwayat_aktivitas(id_user, aktivitas, waktu_aktivitas) 
            VALUES ($idUser, 'Menghapus permintaan barang', NOW())");

    $query1 = "UPDATE riwayat_aktivitas 
                SET id_permintaan = 
                NULL WHERE id_permintaan = $id";
    mysqli_query($conn, $query1);

    $query2 = "DELETE FROM detail_permintaan 
                WHERE id_permintaan = $id";
    mysqli_query($conn, $query2);

    $query = "DELETE FROM permintaan_barang 
                WHERE id_permintaan = $id";
    return mysqli_query($conn, $query);
}

function ambilPesanPermintaanBR() {
    $pesan = $_SESSION['notifikasi_permintaan'] ?? null;
    unset($_SESSION['notifikasi_permintaan']);

    return $pesan;
}

function kodePermintaan($id, $tanggal) {
    return str_pad((string) $id, 3, '0', STR_PAD_LEFT);
}

?>