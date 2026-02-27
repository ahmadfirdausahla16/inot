<?php

include 'database.php';

function select($query)
{
    global $db;

    $result = mysqli_query($db, $query);
    $rows = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $rows[] = $row;
    }
    return $rows;
}

$data_barang = select("SELECT * FROM barang");

?>
<div class="container mt-5">
<h1>Data Barang</h1>
<hr>
<a href="index.php?page=tambah" class="btn btn-primary mb-2">Tambah</a>
<table class="table table-bordered table-striped">
    <thead>
      <tr>
        <th>No</th>
        <th>Nama</th>
        <th>Jumlah</th>
        <th>Harga</th>
        <th>Tanggal</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php $no = 1; ?>
      <?php foreach ($data_barang as $barang) : ?>
        <tr>
              <td><?= $no++; ?></td>
              <td><?= $barang['nama']; ?></td>
              <td><?= $barang['jumlah']; ?></td>
              <td>Rp. <?= number_format($barang['harga'], 0, ',', '.'); ?></td>
              <td><?= date("d/m/Y | H:i:s", strtotime($barang['tanggal'])); ?></td>
              <td width="15%" class="text-center">
                <a href="index.php?page=edit&id=<?= $barang['id_barang']; ?>" 
                  class="btn btn-success">Edit</a>

                <a href="index.php?page=hapus&id=<?= $barang['id_barang']; ?>"
                  class="btn btn-danger"
                  onclick="return confirm('Yakin mau hapus data ini?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
  </table>
</div>