<?php
include "../includes/config.php";
header('Content-Type: application/json');

$tanggal = $_GET['tanggal'] ?? '';
$bulan   = $_GET['bulan'] ?? '';
$tahun   = $_GET['tahun'] ?? '';

$where = [];
if ($tanggal) $where[] = "DATE(tanggal_pesan) = '$tanggal'";
if ($bulan)   $where[] = "DATE_FORMAT(tanggal_pesan, '%Y-%m') = '$bulan'";
if ($tahun)   $where[] = "YEAR(tanggal_pesan) = '$tahun'";
$whereSql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

// grafik lingkaran (kategori)
$sqlKategori = "
  SELECT kategori, SUM(total_harga) AS total_penjualan
  FROM pesanan
  $whereSql
  GROUP BY kategori
";
$resKategori = $conn->query($sqlKategori);
$dataKategori = [];
while ($r = $resKategori->fetch_assoc()) {
  $dataKategori[$r['kategori']] = (int)$r['total_penjualan'];
}

// grafik batang (harian)
$sqlHarian = "
  SELECT DATE(tanggal_pesan) as tgl, SUM(total_harga) as total
  FROM pesanan
  $whereSql
  GROUP BY DATE(tanggal_pesan)
  ORDER BY tgl ASC
";
$resHarian = $conn->query($sqlHarian);
$dataHarian = [];
while ($r = $resHarian->fetch_assoc()) {
  $dataHarian[] = $r;
}

echo json_encode([
  'kategori' => $dataKategori,
  'harian' => $dataHarian
]);
?>
