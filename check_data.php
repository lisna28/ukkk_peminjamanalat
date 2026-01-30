<?php
include "config/koneksi.php";

$result = mysqli_query($koneksi, "SELECT COUNT(*) as count FROM barang");
$row = mysqli_fetch_assoc($result);
echo "Number of rows in barang table: " . $row['count'];
?>
