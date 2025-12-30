<?php
include "../includes/config.php";
session_start();

// validasi role login
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'kasir') {
  header("Location: ../auth/login.php");
  exit;
}

// validasi id pesanan
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
  die("ID pesanan tidak valid!");
}

// ambil data pesanan utama
$q = $conn->prepare("
  SELECT p.*, pl.nama_pelanggan, pe.nama_pegawai 
  FROM pesanan p
  JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
  JOIN pegawai pe ON p.id_pegawai=pe.id_pegawai
  WHERE p.id_pesanan=?
");
$q->bind_param("i", $id);
$q->execute();
$d = $q->get_result()->fetch_assoc();

if (!$d) {
  die("Pesanan tidak ditemukan!");
}

// ambil daftar item
$items = $conn->prepare("
  SELECT d.*, m.nama_menu 
  FROM detail_pesanan d
  JOIN menu m ON d.id_menu=m.id_menu
  WHERE d.id_pesanan=?
");
$items->bind_param("i", $id);
$items->execute();
$resItems = $items->get_result();
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Cetak Struk</title>
<style>
  body {
    font-family: monospace;
    font-size: 13px;
    width: 300px;
    margin: auto;
    color: #000;
  }
  .center {
    text-align: center;
  }
  hr {
    border: none;
    border-top: 1px dashed #000;
    margin: 6px 0;
  }
</style>
</head>
<body onload="window.print()">

<div class="center">
  <b>WARKOP RAJA</b><br>
  Jl. kenangan mantan No.1004<br>
  -------------------------------
</div>

Kasir     : <?= htmlspecialchars($d['nama_pegawai']) ?><br>
Pelanggan : <?= htmlspecialchars($d['nama_pelanggan']) ?><br>
Tanggal   : <?= htmlspecialchars($d['tanggal_pesan']) ?><br>

<hr>

<?php while($it = $resItems->fetch_assoc()){ ?>
<?= str_pad($it['nama_menu'], 15) ?> x<?= $it['jumlah'] ?>  
Rp<?= number_format($it['subtotal'], 0, ',', '.') ?><br>
<?php } ?>

<hr>

<b>TOTAL : Rp<?= number_format($d['total_harga'], 0, ',', '.') ?></b><br>
Metode Bayar: <?= htmlspecialchars($d['metode_bayar']) ?><br>

<hr>

<div class="center">
  <i>Terima kasih sudah mampir!</i><br>
  <i>Semoga harimu menyenangkan ☕</i>
</div>

</body>
</html>
