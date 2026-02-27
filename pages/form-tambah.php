<?php
include 'database.php';

if (isset($_POST['submit'])) {

    $nama   = $_POST['nama'];
    $jumlah = $_POST['jumlah'];
    $harga  = $_POST['harga'];

    mysqli_query($db, "INSERT INTO barang (nama, jumlah, harga)
                       VALUES ('$nama', '$jumlah', '$harga')");

    echo "<script>
            window.location='index.php?page=barang';
          </script>";
    exit;
}
?>

<div class="container mt-5">
    <h3>Tambah Barang</h3>
    <hr>

    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Nama Barang</label>
            <input type="text" name="nama" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Jumlah</label>
            <input type="number" name="jumlah" class="form-control" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="number" name="harga" class="form-control" required>
        </div>

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="./index.php" class="btn btn-secondary">Kembali</a>
    </form>
</div>