<?php
include "../includes/config.php";
session_start();

// tambah menu
if(isset($_POST['tambah'])){
  $nama = $_POST['nama_menu'];
  $kategori = $_POST['id_kategori'];
  $harga = $_POST['harga'];
  $stok = $_POST['stok'];

  $file = $_FILES['gambar']['name'];
  $tmp  = $_FILES['gambar']['tmp_name'];
  $path = "../uploads/" . $file;

  if(move_uploaded_file($tmp, $path)){
    $query = $conn->query("INSERT INTO menu(nama_menu, id_kategori, harga, stok, gambar_menu) 
                           VALUES('$nama','$kategori','$harga','$stok','$file')");
    if($query){
      $_SESSION['pesan'] = ['type' => 'success', 'text' => 'Menu berhasil ditambahkan!'];
    } else {
      $_SESSION['pesan'] = ['type' => 'error', 'text' => 'Gagal menambahkan menu!'];
    }
  } else {
    $_SESSION['pesan'] = ['type' => 'error', 'text' => 'Upload gambar gagal!'];
  }

  header("Location: menu.php");
  exit();
}

// hapus menu
if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  $query = $conn->query("DELETE FROM menu WHERE id_menu=$id");
  if($query){
    $_SESSION['pesan'] = ['type' => 'success', 'text' => 'Menu berhasil dihapus!'];
  } else {
    $_SESSION['pesan'] = ['type' => 'error', 'text' => 'Gagal menghapus menu!'];
  }
  header("Location: menu.php");
  exit();
}

// ambil data menu
$menus = $conn->query("SELECT m.*, k.nama_kategori FROM menu m 
                       JOIN kategori_menu k ON m.id_kategori=k.id_kategori");
?>

<!DOCTYPE html>
<html>
<head>
  <title>Kelola Menu</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/menu.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container-menu">
    <h2>Kelola Menu</h2>
    <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>

    <form method="post" enctype="multipart/form-data" class="form-menu">
      <input type="text" name="nama_menu" placeholder="Nama menu" required>
      <select name="id_kategori">
        <?php 
          $kat = $conn->query("SELECT * FROM kategori_menu");
          while($k = $kat->fetch_assoc()){
            echo "<option value='{$k['id_kategori']}'>{$k['nama_kategori']}</option>";
          }
        ?>
      </select>
      <input type="number" name="harga" placeholder="Harga" required>
      <input type="number" name="stok" placeholder="Stok" required>
      <input type="file" name="gambar" required>
      <button type="submit" name="tambah" class="btn-tambah">Tambah Menu</button>
    </form>

    <table class="menu-table" border="1" cellpadding="5">
      <tr>
        <th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Gambar</th><th>Aksi</th>
      </tr>
      <?php while($m = $menus->fetch_assoc()){ ?>
      <tr>
        <td><?= $m['nama_menu'] ?></td>
        <td><?= $m['nama_kategori'] ?></td>
        <td><?= $m['harga'] ?></td>
        <td><?= $m['stok'] ?></td>
        <td><img src="../uploads/<?= $m['gambar_menu'] ?>" width="80"></td>
        <td>
          <a href="?hapus=<?= $m['id_menu'] ?>" class="btn-hapus"
             onclick="return confirmHapus(event, <?= $m['id_menu'] ?>)">hapus</a>
        </td>
      </tr>
      <?php } ?>
    </table>
  </div>

  <?php if(isset($_SESSION['pesan'])): ?>
    <script>
      let notif = <?= json_encode($_SESSION['pesan']) ?>;
    </script>
    <?php unset($_SESSION['pesan']); ?>
  <?php endif; ?>

  <script src="../assets/js/menu.js"></script>
</body>
</html>
