<?php
session_start();
require_once "../includes/config.php";

// cek login
if (!isset($_SESSION['username']) || !isset($_SESSION['role'])) {
  header("Location: ../login.php");
  exit;
}

// cek role
switch (strtolower($_SESSION['role'])) {
  case 'admin':
    // lanjut ke dashboard admin
    break;
  case 'kasir':
    header("Location: ../kasir/dashboard.php");
    exit;
  case 'user':
    header("Location: ../user/dashboard.php");
    exit;
  default:
    session_destroy();
    header("Location: ../login.php");
    exit;
}

// ambil data dari db
$menu = $conn->query("SELECT COUNT(*) AS jml FROM menu")->fetch_assoc()['jml'];
$pegawai = $conn->query("SELECT COUNT(*) AS jml FROM pegawai")->fetch_assoc()['jml'];
$pelanggan = $conn->query("SELECT COUNT(*) AS jml FROM pelanggan")->fetch_assoc()['jml'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Warkop Raja</title>
  <link rel="stylesheet" href="../assets/css/dashboard.css">
</head>
<body>
  <nav class="navbar">
    <div class="nav-left"><h2>Admin Warkop Raja</h2></div>
    <div class="nav-right">
      <a href="menu.php">Menu</a>
      <a href="pegawai.php">Pegawai</a>
      <a href="pelanggan.php">Pelanggan</a>
      <a href="laporan.php">Laporan</a>
      <a href="../logout.php" class="logout-btn">Logout</a>
    </div>
  </nav>

  <main class="dashboard-container">
    <section class="welcome-section">
      <h1>Dashboard Admin</h1>
      <p>Selamat datang di sistem manajemen <b>Warkop Raja</b>, 
         <span><?= htmlspecialchars($_SESSION['username']) ?></span> 👋</p>
    </section>

    <section class="cards-section">
      <div class="card"><h3>Total Menu</h3><p><?= $menu ?></p></div>
      <div class="card"><h3>Total Pegawai</h3><p><?= $pegawai ?></p></div>
      <div class="card"><h3>Total Pelanggan</h3><p><?= $pelanggan ?></p></div>
    </section>
  </main>

  <footer class="footer">
    <p>© <?= date('Y') ?> Warkop Raja. All rights reserved.</p>
  </footer>
</body>
</html>
