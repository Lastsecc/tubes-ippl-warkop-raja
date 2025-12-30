<?php
include "../includes/config.php";

// ambil data menu + kategori-nya
$q = $conn->query("
  SELECT menu.*, kategori_menu.nama_kategori 
  FROM menu 
  JOIN kategori_menu ON menu.id_kategori = kategori_menu.id_kategori 
  WHERE menu.status_menu = 'Tersedia'
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Menu Warkop Raja</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <header class="navbar">
    <div class="logo">☕ Warkop Raja</div>
    <nav>
      <ul>
        <li><a href="../index.php">Beranda</a></li>
        <li><a href="menu_user.php">Menu</a></li>
        <li><a href="../about.php">Tentang</a></li>
        <li><a href="../contact.php">Kontak</a></li>
        <li><a href="../login.php" class="btn-login">Login</a></li>
      </ul>
    </nav>
  </header>

  <h2>Menu Warkop Raja</h2>
  <div class="cards">
    <?php while($m = $q->fetch_assoc()){ ?>
      <div class="card">
        <!-- tampilkan gambar -->
        <?php if (!empty($m['gambar_menu'])) { ?>
          <img src="../uploads/<?= htmlspecialchars($m['gambar_menu']) ?>" alt="<?= htmlspecialchars($m['nama_menu']) ?>" width="150">
        <?php } else { ?>
          <img src="../assets/img/no-image.png" alt="no image" width="150">
        <?php } ?>

        <!-- tampilkan nama & kategori -->
        <h3><?= htmlspecialchars($m['nama_menu']) ?></h3>
        <p><?= htmlspecialchars($m['nama_kategori']) ?></p>
        <b><?= number_format($m['harga'], 0, ',', '.') ?></b>
      </div>
    <?php } ?>
  </div>
</body>
</html>
