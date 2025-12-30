<?php
include "../includes/config.php";
session_start();

// 🧾 Ambil id pegawai dari session login (fallback ke 2)
$id_pegawai = $_SESSION['id_pegawai'] ?? 2;

if (isset($_POST['simpan_pesanan'])) {

  // 🧍‍♂️ Cek pelanggan baru
  if ($_POST['id_pelanggan'] == 'baru') {
    $nama_baru = trim($_POST['pelanggan_baru']);

    if (!empty($nama_baru)) {
      $conn->query("INSERT INTO pelanggan (nama_pelanggan) VALUES ('$nama_baru')");
      $id_pelanggan = $conn->insert_id;
    } else {
      echo "<script>alert('Nama pelanggan baru tidak boleh kosong!'); history.back();</script>";
      exit;
    }
  } else {
    $id_pelanggan = $_POST['id_pelanggan'];
  }

  // 💳 Ambil data input
  $metode_bayar = $_POST['metode_bayar'];
  $catatan = $_POST['catatan'] ?? '';
  $total = 0;

  // 💰 Hitung total harga
  foreach ($_POST['id_menu'] as $i => $id_menu) {
    $harga = $_POST['harga'][$i];
    $jumlah = $_POST['jumlah'][$i];
    $subtotal = $harga * $jumlah;
    $total += $subtotal;
  }

  // simpan pesanan
$conn->query("INSERT INTO pesanan 
  (id_pelanggan, id_pegawai, total_harga, metode_bayar, catatan, tanggal_pesan, status_pesanan)
  VALUES 
  ('$id_pelanggan', '$id_pegawai', '$total', '$metode_bayar', '$catatan', NOW(), 'Proses')");

$id_pesanan = $conn->insert_id;

  // 📦 Simpan detail pesanan
  foreach ($_POST['id_menu'] as $i => $id_menu) {
    $harga = $_POST['harga'][$i];
    $jumlah = $_POST['jumlah'][$i];
    $subtotal = $harga * $jumlah;

    $conn->query("
      INSERT INTO detail_pesanan (id_pesanan, id_menu, jumlah, harga_satuan, subtotal)
      VALUES ('$id_pesanan', '$id_menu', '$jumlah', '$harga', '$subtotal')
    ");
  }

  // ✅ Setelah simpan, buka struk & invoice
  echo "<script>
    alert('Pesanan berhasil disimpan!');
    window.open('cetak_struk.php?id=$id_pesanan', '_blank');
    window.location.href = 'invoice.php?id=$id_pesanan';
  </script>";
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Input Order - Kasir</title>
  <link rel="stylesheet" href="../assets/css/kasir.css">
  <script src="../assets/js/input_order.js" defer></script>
</head>

<body>
  <h2>Halaman Kasir - Input Pesanan</h2>

  <form method="post">
    <!-- PILIH PELANGGAN -->
    <label for="pelanggan">Pelanggan:</label>
    <select name="id_pelanggan" id="id_pelanggan" onchange="cekPelanggan()">
      <option value="">-- Pilih Pelanggan --</option>
      <?php
        $pelanggan = $conn->query("SELECT * FROM pelanggan");
        while ($p = $pelanggan->fetch_assoc()) {
          echo "<option value='{$p['id_pelanggan']}'>{$p['nama_pelanggan']}</option>";
        }
      ?>
      <option value="baru">+ Tambah Pelanggan Baru</option>
    </select>

    <input type="text" name="pelanggan_baru" id="pelanggan_baru"
           placeholder="Masukkan nama pelanggan baru" style="display:none;">

    <!-- DAFTAR MENU -->
    <table id="menuTable">
      <tr>
        <th>Menu</th>
        <th>Harga</th>
        <th>Jumlah</th>
        <th>Subtotal</th>
        <th>Aksi</th>
      </tr>

      <?php $menu = $conn->query("SELECT * FROM menu WHERE status_menu='Tersedia'"); ?>
      <tr>
        <td>
          <select name="id_menu[]" onchange="updateHarga(this)">
            <?php
              $menu->data_seek(0);
              while ($mn = $menu->fetch_assoc()) {
                echo "<option value='{$mn['id_menu']}' data-harga='{$mn['harga']}'>{$mn['nama_menu']}</option>";
              }
            ?>
          </select>
        </td>
        <td><input type="number" name="harga[]" readonly></td>
        <td><input type="number" name="jumlah[]" min="1" value="1" onchange="hitungSubtotal(this)"></td>
        <td><input type="number" name="subtotal[]" readonly></td>
        <td><button type="button" class="hapus" onclick="hapusRow(this)">Hapus</button></td>
      </tr>
    </table>

    <button type="button" id="tambahMenuBtn" onclick="tambahRow()">+ Tambah Menu</button>

    <!-- TOTAL HARGA -->
    <div class="total-container">
      Total: Rp <span id="total_harga">0</span>
    </div>

    <!-- METODE BAYAR -->
    <label>Metode Bayar:</label>
    <select name="metode_bayar" required>
      <option value="Tunai">Tunai</option>
      <option value="QRIS">QRIS</option>
      <option value="Transfer">Transfer</option>
    </select>

    <!-- CATATAN -->
    <label>Catatan:</label>
    <textarea name="catatan" placeholder="Catatan tambahan..."></textarea>

    <!-- SIMPAN -->
    <button type="submit" name="simpan_pesanan">Simpan & Cetak Invoice</button>
  </form>
</body>
</html>
