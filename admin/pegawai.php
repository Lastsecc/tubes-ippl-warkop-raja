<?php
include "../includes/auth.php";
include "../includes/config.php";

$notif = ""; // buat nampung status notifikasi

if (isset($_POST['tambah'])) {
  $nama = $_POST['nama'];
  $jabatan = $_POST['jabatan'];
  $no_hp = $_POST['no_hp'];
  $alamat = $_POST['alamat'];
  $tanggal = $_POST['tanggal_masuk'];
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
  $role = $_POST['role'];

  $insertPegawai = $conn->query("INSERT INTO pegawai (nama_pegawai, jabatan, no_hp, alamat, tanggal_masuk)
                                 VALUES ('$nama','$jabatan','$no_hp','$alamat','$tanggal')");
  if ($insertPegawai) {
    $idPegawai = $conn->insert_id;
    $insertAkun = $conn->query("INSERT INTO akun_user (username, password, role, id_pegawai)
                                VALUES ('$username','$password','$role','$idPegawai')");
    if ($insertAkun) {
      $notif = "success_add";
    } else {
      $notif = "error_add";
    }
  } else {
    $notif = "error_add";
  }
}

if (isset($_GET['hapus'])) {
  $id = $_GET['hapus'];
  $deleteAkun = $conn->query("DELETE FROM akun_user WHERE id_pegawai='$id'");
  $deletePegawai = $conn->query("DELETE FROM pegawai WHERE id_pegawai='$id'");
  if ($deleteAkun && $deletePegawai) {
    $notif = "success_delete";
  } else {
    $notif = "error_delete";
  }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Pegawai - Warkop Raja</title>
  <link rel="stylesheet" href="../assets/css/pegawai.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>
  <div class="container">
    <div class="header">
      <h2>Data Pegawai</h2>
      <a href="dashboard.php" class="btn-back">← Kembali ke Dashboard</a>
    </div>

    <form method="post" class="form-grid">
      <input type="text" name="nama" placeholder="Nama Pegawai" required>
      <input type="text" name="jabatan" placeholder="Jabatan" required>
      <input type="text" name="no_hp" placeholder="No HP" required>
      <textarea name="alamat" placeholder="Alamat" rows="2" required></textarea>
      <input type="date" name="tanggal_masuk" required>
      <input type="text" name="username" placeholder="Username" required>
      <input type="password" name="password" placeholder="Password" required>
      <select name="role" required>
        <option value="Admin">Admin</option>
        <option value="Kasir">Kasir</option>
        <option value="Pegawai">Pegawai</option>
      </select>
      <button type="submit" name="tambah" class="btn-tambah">Tambah</button>
    </form>

    <table id="menuTable" class="data-table">
      <thead>
        <tr>
          <th>No</th>
          <th>Nama</th>
          <th>Jabatan</th>
          <th>No HP</th>
          <th>Role</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php
        $no = 1;
        $data = $conn->query("SELECT pegawai.*, akun_user.role 
                              FROM pegawai 
                              LEFT JOIN akun_user ON pegawai.id_pegawai = akun_user.id_pegawai");
        while ($d = $data->fetch_assoc()) {
          echo "<tr>
                  <td>{$no}</td>
                  <td>{$d['nama_pegawai']}</td>
                  <td>{$d['jabatan']}</td>
                  <td>{$d['no_hp']}</td>
                  <td>{$d['role']}</td>
                  <td>
                    <a href='?hapus={$d['id_pegawai']}' class='hapus' onclick='return confirmHapus(event)'>Hapus</a>
                  </td>
                </tr>";
          $no++;
        }
        ?>
      </tbody>
    </table>

    <div class="btn-area">
      <button onclick="tambahRow()" class="btn">Tambah Baris</button>
    </div>
  </div>

  <script>
    const notif = "<?= $notif ?>";
  </script>
  <script src="../assets/js/pegawai.js"></script>
</body>
</html>
