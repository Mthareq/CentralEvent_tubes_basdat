<?php
// Session digunakan untuk menyimpan informasi pengguna yang berhasil login.
session_start();

// Muat koneksi database.
require_once __DIR__ . '/../config/config.php';

// File ini hanya boleh diproses setelah form login dikirim.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../pages/login.php');
    exit;
}

// Ambil email dan password yang diketik di form.
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';

// Pastikan kedua kolom sudah diisi.
if ($email === '' || $password === '') {
    $_SESSION['login_error'] = 'Email dan password wajib diisi.';
    header('Location: ../pages/login.php');
    exit;
}

// Cari akun dengan email tersebut di tabel user.
// Tanda ? akan diisi dengan email secara aman oleh bind_param().
$stmt = $conn->prepare("SELECT id_user, nama, password, role_global FROM user WHERE email = ? LIMIT 1");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

// Ambil data akun jika email ditemukan.
if ($user = $result->fetch_assoc()) {
    // Cocokkan password hash, atau password teks lama yang sudah tersimpan di database.
    if (password_verify($password, $user['password']) || hash_equals((string) $user['password'], $password)) {
        // Simpan data akun agar halaman lain tahu siapa yang sedang login.
        $_SESSION['user_id'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['role'] = $user['role_global'];

        // Login berhasil, buka dashboard.
        header('Location: ../pages/dashboard.php');
        exit;
    }
}

// Email tidak ditemukan atau password tidak cocok.
$_SESSION['login_error'] = 'Email atau password salah.';
header('Location: ../pages/login.php');
exit;