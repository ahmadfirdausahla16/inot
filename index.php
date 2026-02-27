<?php
$page = $_GET['page'] ?? 'dashboard';
include "layout/header.php";
?>
<div class="content-wrapper">

<section class="content">
  <div class="container-fluid">

    <?php

    $page = $_GET['page'] ?? 'dashboard';

    switch ($page) {

        case 'barang':
            include "pages/data-barang.php";
            break;

        case 'tambah':
            include "pages/form-tambah.php";
            break;

        case 'edit':
            include "pages/edit.php";
            break;

        case 'hapus':
            include "pages/hapus.php";
            break;

        default:
            include "pages/dashboard.php";
    }

    ?>

  </div>
</section>

</div>

<?php
include "layout/footer.php";
?>