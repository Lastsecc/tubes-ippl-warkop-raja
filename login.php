<?php
session_start();
include "includes/config.php";

if (isset($_POST['login'])) {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  // pakai prepared statement biar aman
  $stmt = $conn->prepare("SELECT * FROM akun_user WHERE username = ? AND password = ?");
  $stmt->bind_param("ss", $username, $password);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();

    // pastiin role diset lowercase biar gak error di perbandingan
    $role = strtolower($data['role']);

    // simpan session
    $_SESSION['username'] = $data['username'];
    $_SESSION['role'] = $role;

    // arahkan sesuai role
    switch ($role) {
      case 'admin':
        header("Location: admin/dashboard.php");
        break;
      case 'kasir':
        header("Location: kasir/input_order.php");
        break;
      case 'user':
        header("Location: user/menu_user.php");
        break;
      default:
        // kalo role gak dikenal, balikin ke login
        session_destroy();
        header("Location: login.php");
        break;
    }
    exit;
  } else {
    echo "<script>alert('Username atau password salah!');</script>";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Warkop Raja</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="login-container">
    <h2>Login Warkop Raja</h2>
    <form method="post">
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <button type="submit" name="login">Masuk</button>
    </form>
    <a href="index.php" class="btn-back">← Kembali ke Beranda</a>
  </div>
</body>
</html>
