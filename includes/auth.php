<?php
session_start();
include "config.php";

// ===== LOGIN PROSES =====
if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    // ambil data user dari tabel akun_user
    $query = $conn->query("SELECT * FROM akun_user WHERE username='$username' LIMIT 1");
    $user = $query->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {
        // simpan ke session
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // arahkan sesuai role
        if ($user['role'] == 'Admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($user['role'] == 'Kasir') {
            header("Location: ../kasir/input_order.php");
        } else {
            header("Location: ../index.php");
        }
        exit;
    } else {
        $_SESSION['error'] = "Username atau password salah njirr 😭";
        header("Location: ../login.php");
        exit;
    }
}

// ===== LOGOUT PROSES =====
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../login.php");
    exit;
}

// ===== CEK SESSION =====
// buat halaman yang butuh login
function cekLogin() {
    if (!isset($_SESSION['id_user'])) {
        header("Location: ../login.php");
        exit;
    }
}
?>
