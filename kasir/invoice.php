<?php
require_once '../includes/config.php';
require_once '../vendor/autoload.php'; // pastiin composer dompdf sudah diinstall

use Dompdf\Dompdf;

$id = $_GET['id'];
$q = $conn->query("SELECT p.*, pl.nama_pelanggan, pe.nama_pegawai 
                   FROM pesanan p
                   JOIN pelanggan pl ON p.id_pelanggan=pl.id_pelanggan
                   JOIN pegawai pe ON p.id_pegawai=pe.id_pegawai
                   WHERE p.id_pesanan='$id'");
$d = $q->fetch_assoc();

$items = $conn->query("SELECT d.*, m.nama_menu FROM detail_pesanan d
                       JOIN menu m ON d.id_menu=m.id_menu
                       WHERE d.id_pesanan='$id'");

$html = '
<h2>Warkop Raja</h2>
<p>Invoice No: '.$d['id_pesanan'].'<br>
Tanggal: '.$d['tanggal_pesan'].'<br>
Kasir: '.$d['nama_pegawai'].'<br>
Pelanggan: '.$d['nama_pelanggan'].'</p>

<table border="1" cellpadding="5" cellspacing="0" width="100%">
<tr><th>Menu</th><th>Harga</th><th>Jumlah</th><th>Subtotal</th></tr>';
while($it = $items->fetch_assoc()){
  $html .= "<tr>
    <td>{$it['nama_menu']}</td>
    <td>{$it['harga_satuan']}</td>
    <td>{$it['jumlah']}</td>
    <td>{$it['subtotal']}</td>
  </tr>";
}
$html .= "</table>
<h3>Total: Rp ".number_format($d['total_harga'],0,',','.')."</h3>
<p>Metode Bayar: {$d['metode_bayar']}</p>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A5');
$dompdf->render();
$dompdf->stream("invoice_{$d['id_pesanan']}.pdf", array("Attachment"=>false));
?>
