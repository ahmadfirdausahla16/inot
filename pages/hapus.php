<?php
include 'database.php';

$id = (int) $_GET['id'];;
mysqli_query($db, "DELETE FROM barang WHERE id_barang = $id"); //Ini perintah buat hapusnya

echo "<script>
        window.location='index.php?page=barang';
      </script>";
exit;