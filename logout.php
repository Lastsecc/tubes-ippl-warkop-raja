<?php
session_start();

// hapus semua data session
session_unset();

// hancurin session
session_destroy();

// balikin ke halaman login
header("Location: login.php");
exit;
?>
