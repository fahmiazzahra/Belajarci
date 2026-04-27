<?php
$hlm = "Home";
if(uri_string()!=""){
  $hlm = ucwords(uri_string());
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <title>Toko - <?= $hlm ?></title>

  <!-- CSS -->
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/css/style.css') ?>" rel="stylesheet">
</head>

<body>

<!-- HEADER -->
<?= $this->include('components/header') ?>

<!-- SIDEBAR -->
<?= $this->include('components/sidebar') ?>

<main id="main" class="main">

  <!-- ✅ INI BAGIAN DATA TABLES -->
  <div class="pagetitle">
    <h1>Data Tables</h1>

    <!-- ✅ BREADCRUMB -->
    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <?php if($hlm != "Home"): ?>
          <li class="breadcrumb-item active"><?= $hlm ?></li>
        <?php endif; ?>
      </ol>
    </nav>
  </div>

  <section class="section">
    <div class="row">
      <div class="col-lg-12">

        <div class="card">
          <div class="card-body">

            <!-- ✅ JUDUL CARD (PROFILE) -->
            <h5 class="card-title"><?= $hlm ?></h5>

            <!-- ISI -->
            <?= $this->renderSection('content') ?>

          </div>
        </div>

      </div>
    </div>
  </section>

</main>

<!-- FOOTER -->
<?= $this->include('components/footer') ?>

<!-- JS -->
<script src="<?= base_url('NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>