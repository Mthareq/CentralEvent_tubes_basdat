<?php

session_start();
global $conn;

include "../config/config.php";

$email = $_POST['email'];
$password = $_POST['password'];

$query = "SELECT id_user, nama, role_global 
        FROM user 
        WHERE email = '$email' AND password = '$password' LIMIT 1";
$result = mysqli_query($conn, $query);
$user = mysqli_fetch_assoc($result);

if ($user) {
    $_SESSION['user_id'] = $user['id_user'];
    $_SESSION['nama'] = $user['nama'];
    $_SESSION['role'] = $user['role_global'];

    header('Location: ../pages/dashboard.php');
    exit;
}

$_SESSION['login_error'] = 'Email atau password salah.';
header('Location: ../pages/login.php');
exit;

?>