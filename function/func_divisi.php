<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function showData() {
    global $conn;

    $query = "SELECT 
                    divisi.id_divisi,
                    divisi.nama_divisi,
                    divisi.deskripsi,
                    COUNT(DISTINCT anggota_divisi.id_anggota_divisi) AS totalAnggota,
                    COUNT(DISTINCT jobdesk.id_jobdesk) AS totalJobdesk
            FROM 
                    divisi
            LEFT JOIN 
                    anggota_divisi ON divisi.id_divisi = anggota_divisi.id_divisi
            LEFT JOIN 
                    jobdesk ON divisi.id_divisi = jobdesk.id_divisi
            GROUP BY 
                    divisi.id_divisi, divisi.nama_divisi, divisi.deskripsi
            ORDER BY 
                    divisi.id_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function getDivisi($id) {
    global $conn;

    $query = "SELECT id_divisi, nama_divisi, deskripsi 
        FROM divisi 
        WHERE id_divisi = $id LIMIT 1";
    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

function tambahDivisi($conn, $nama, $deskripsi) {
    global $conn;

    $query = "INSERT INTO divisi(nama_divisi, deskripsi) 
            VALUES ('$nama', '$deskripsi')";
    return mysqli_query($conn, $query);
}

function editDivisi($conn, $id, $nama, $deskripsi) {
    global $conn;

    $query = "UPDATE divisi 
            SET nama_divisi = '$nama', deskripsi = '$deskripsi' 
            WHERE id_divisi = $id";
    return mysqli_query($conn, $query);
}

function hapusDivisi($conn, $id) {
    global $conn;

    $query = "DELETE FROM divisi WHERE id_divisi = $id";
    return mysqli_query($conn, $query);
}

function ambilPesanDivisi() {
    $pesan = $_SESSION['notifikasi_divisi'] ?? null;
    unset($_SESSION['notifikasi_divisi']);

    return $pesan;
}

?>