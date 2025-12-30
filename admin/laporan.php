<?php
include "../includes/config.php";
$tgl = date('Y-m-d');
$q = $conn->query("SELECT p.*, c.nama_pelanggan 
                   FROM pesanan p 
                   JOIN pelanggan c ON p.id_pelanggan = c.id_pelanggan 
                   WHERE DATE(p.tanggal_pesan)='$tgl'");
$total = 0;
$jumlah_transaksi = 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Penjualan <?= $tgl ?></title>
  <link rel="stylesheet" href="../assets/css/laporan.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
  <div class="container">
    <h2>Laporan Penjualan <span><?= $tgl ?></span></h2>

    <div class="action-btns">
      <a href="dashboard.php" class="btn-back">⬅ Kembali ke Dashboard</a>
      <button class="btn-print" onclick="cetakLaporan()">🧾 Cetak PDF</button>
    </div>

    <!-- Filter -->
    <div class="filter-box">
      <form id="filterForm">
        <label>Tanggal:</label>
        <input type="date" id="tanggal">
        <label>Bulan:</label>
        <input type="month" id="bulan">
        <label>Tahun:</label>
        <input type="number" id="tahun" placeholder="2025">
        <button type="button" id="filterBtn">Filter</button>
      </form>
    </div>

    <table class="tabel-laporan">
      <thead>
        <tr>
          <th>No</th>
          <th>Pelanggan</th>
          <th>Total</th>
          <th>Metode</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
      <?php $no=1; while($d=$q->fetch_assoc()){ 
        $total += $d['total_harga']; 
        $jumlah_transaksi++;
      ?>
        <tr>
          <td><?= $no++ ?></td>
          <td><?= $d['nama_pelanggan'] ?></td>
          <td>Rp<?= number_format($d['total_harga'],0,',','.') ?></td>
          <td><?= ucfirst($d['metode_bayar']) ?></td>
          <td><span class="status <?= strtolower($d['status_pesanan']) ?>"><?= ucfirst($d['status_pesanan']) ?></span></td>
        </tr>
      <?php } ?>
      </tbody>
      <tfoot>
        <tr>
          <td colspan="2"><b>Total Transaksi</b></td>
          <td colspan="3"><?= $jumlah_transaksi ?></td>
        </tr>
        <tr>
          <td colspan="2"><b>Total Pendapatan</b></td>
          <td colspan="3"><b>Rp<?= number_format($total,0,',','.') ?></b></td>
        </tr>
      </tfoot>
    </table>

    <!-- Grafik -->
    <div class="chart-section">
      <h3>Perbandingan Penjualan (Makanan, Minuman, Snack)</h3>
      <canvas id="pieChart"></canvas>

      <h3>Peningkatan Penjualan Harian / Bulanan</h3>
      <canvas id="barChart"></canvas>
    </div>
  </div>

  <script src="../assets/js/laporan.js"></script>
</body>
</html>
