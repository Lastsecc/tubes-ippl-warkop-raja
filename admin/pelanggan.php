<?php
include "../includes/auth.php";
include "../includes/config.php";

$notif = "";

if(isset($_POST['tambah'])){
  $nama = $_POST['nama'];
  $nohp = $_POST['nohp'];
  $conn->query("INSERT INTO pelanggan(nama_pelanggan,no_hp) VALUES('$nama','$nohp')");
  $notif = "Data pelanggan berhasil ditambahkan!";
}

if(isset($_GET['hapus'])){
  $id = $_GET['hapus'];
  $conn->query("DELETE FROM pelanggan WHERE id_pelanggan='$id'");
  $notif = "Data pelanggan berhasil dihapus!";
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pelanggan</title>
  <link rel="stylesheet" href="../assets/css/pelanggan.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container">
    <h2>Data Pelanggan</h2>
    <form method="post" class="form-input">
      <input type="text" name="nama" placeholder="Nama Pelanggan" required>
      <input type="text" name="nohp" placeholder="No HP" required>
      <button name="tambah" class="btn-tambah">Tambah</button>
    </form>

    <table class="tabel-pelanggan">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>No HP</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
      <?php
      $no=1;
      $data = $conn->query("SELECT * FROM pelanggan");
      while($d=$data->fetch_assoc()){
        echo "
        <tr>
          <td>$no</td>
          <td>{$d['nama_pelanggan']}</td>
          <td>{$d['no_hp']}</td>
          <td><a href='?hapus={$d['id_pelanggan']}' class='btn-hapus' onclick='return confirmHapus(event)'>Hapus</a></td>
        </tr>";
        $no++;
      }
      ?>
      </tbody>
    </table>
  </div>

  <script>
    const notif = "<?= $notif ?>";
  </script>
  <script src="../assets/js/pelanggan.js"></script>
</body>
</html>
