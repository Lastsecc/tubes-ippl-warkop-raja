<?php
session_start();
include 'includes/config.php';
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warkop Raja</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <header class="navbar">
    <div class="logo">☕ Warkop Raja</div>
    <nav>
      <ul>
        <li><a href="index.php">Beranda</a></li>
        <li><a href="user/menu_user.php">Menu</a></li>
        <li><a href="about.php">Tentang</a></li>
        <li><a href="contact.php">Kontak</a></li>
        <li><a href="login.php" class="btn-login">Login</a></li>
      </ul>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h1>Wellcome to <span>WarJa</span></h1>
      <p>Tempat nongkrong santai dengan kopi terenak dan suasana paling chill se-Indonesia</p>
      <a href="user/menu_user.php" class="btn-primary">Lihat Menu</a>
    </div>
  </section>

  <section class="features">
    <div class="feature">
      <h3>☕ Kopi Asli</h3>
      <p>Kopi pilihan langsung dari petani lokal terbaik di nusantara.</p>
    </div>
    <div class="feature">
      <h3>🍴 Menu Variatif</h3>
      <p>Dari nasi goreng sampe roti bakar, semua siap nemenin ngopi kamu.</p>
    </div>
    <div class="feature">
      <h3>💻 Wi-Fi Gratis</h3>
      <p>Cocok buat nugas, santai, atau sekadar scroll TikTok 🤭</p>
    </div>
  </section>

  <footer>
    <p>© <?= date("Y") ?> Warkop Raja. All Rights Reserved.</p>
  </footer>

  <script src="assets/js/script.js"></script>
</body>
</html>
