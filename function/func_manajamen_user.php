<?php

include "../config/config.php";

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function showData() {
    global $conn;

    $query = "SELECT id_user, nama, email, role_global, status_akun 
            FROM user 
            ORDER BY id_user";
    $result = mysqli_query($conn, $query);
    $data = [];

    $data = [];
    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function showDivisi() {
    global $conn;

    $query = "SELECT id_divisi, nama_divisi 
            FROM divisi 
            ORDER BY nama_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function showKeanggotaan($idUser) {
    global $conn;

    $query = "SELECT anggota_divisi.id_anggota_divisi,
                    divisi.nama_divisi,
                    anggota_divisi.jabatan,
                    anggota_divisi.tanggal_bergabung
            FROM anggota_divisi
            LEFT JOIN divisi ON anggota_divisi.id_divisi = divisi.id_divisi
            WHERE anggota_divisi.id_user = $idUser
            ORDER BY anggota_divisi.tanggal_bergabung, divisi.nama_divisi";
    $result = mysqli_query($conn, $query);
    $data = [];

    foreach ($result as $row) {
        $data[] = $row;
    }

    return $data;
}

function getUser($id) {
    global $conn;

    $query = "SELECT id_user, nama, email, role_global, status_akun FROM user WHERE id_user = $id LIMIT 1";
    $result = mysqli_query($conn, $query);

    return mysqli_fetch_assoc($result);
}

function insertUser($conn, $nama, $email, $password, $role, $status) {
    global $conn;

    $query = "INSERT INTO user(nama, email, password, role_global, status_akun) 
    VALUES ('$nama', '$email', '$password', '$role', '$status')";
    mysqli_query($conn, $query);
    $idUser = mysqli_insert_id($conn);

    mysqli_query($conn, "INSERT INTO riwayat_aktivitas(id_user, aktivitas, nilai_baru, waktu_aktivitas) 
            VALUES ($idUser, 'Menambahkan akun panitia $nama', '$role', NOW())");

    return $idUser;
}

function updateUser($conn, $id, $nama, $email, $password, $role, $status) {
    global $conn;

    if ($password === '') {
        $query = "UPDATE user SET nama = '$nama', email = '$email', role_global = '$role', status_akun = '$status' 
        WHERE id_user = $id";
    } else {
        $query = "UPDATE user SET nama = '$nama', email = '$email', password = '$password', role_global = '$role', status_akun = '$status' 
        WHERE id_user = $id";
    }

    return mysqli_query($conn, $query);
}

function hapusUser($conn, $id) {
    global $conn;

    $query = "DELETE FROM user WHERE id_user = $id";
    return mysqli_query($conn, $query);
}

function insertKeanggotaan($conn, $idUser, $idDivisi, $jabatan, $tanggal) {
    global $conn;

    mysqli_query($conn, "DELETE FROM anggota_divisi WHERE id_user = $idUser");

    $query = "INSERT INTO anggota_divisi(id_user, id_divisi, jabatan, tanggal_bergabung) VALUES ($idUser, $idDivisi, '$jabatan', '$tanggal')";
    return mysqli_query($conn, $query);
}

function hapusKeanggotaan($conn, $id) {
    global $conn;

    $query = "DELETE FROM anggota_divisi WHERE id_anggota_divisi = $id";
    return mysqli_query($conn, $query);
}

function hapusSemuaKeanggotaan($conn, $idUser) {
    global $conn;

    $query = "DELETE FROM anggota_divisi WHERE id_user = $idUser";
    return mysqli_query($conn, $query);
}


function ambilPesan() {
    $pesan = $_SESSION['notifikasi'] ?? null;
    unset($_SESSION['notifikasi']);

    return $pesan;
}

function inisial($nama) {
    static $nomor = 0;
    $nomor++;

    return $nomor;
}

?>