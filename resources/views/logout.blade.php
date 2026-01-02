<?php
session_start();

/* Hapus semua data session */
$_SESSION = [];
session_unset();
session_destroy();

/* Cegah cache halaman lama */
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

/* Redirect ke dashboard umum */
header("Location: dashboardUmum.php");
exit;
