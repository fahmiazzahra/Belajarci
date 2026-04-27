<?php
$hlm = "Home";
if (uri_string() != "") {
  $hlm = ucfirst(uri_string());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Toko - <?= $hlm ?></title>

  <!-- 🔥 GOOGLE FONT (WAJIB) -->
  <link href="https://fonts.gstatic.com" rel="preconnect">
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700|Nunito:300,400,600,700|Poppins:300,400,500,600,700" rel="stylesheet">

  <!-- CSS -->
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/vendor/boxicons/css/boxicons.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('NiceAdmin/assets/css/style.css') ?>" rel="stylesheet">

  <!-- 🔥 FIX FONT GLOBAL -->
  <style>
    body {
      font-family: "Open Sans", sans-serif;
    }
    h1, h2, h3, h4, h5, h6 {
      font-family: "Nunito", sans-serif;
    }
  </style>

</head>

<body>

<?= $this->include('components/header') ?>
<?= $this->include('components/sidebar') ?>

<main id="main" class="main">

  <!-- 🔥 PAGETITLE -->
  <div class="pagetitle">
    <h1>Data Tables</h1>

    <nav>
      <ol class="breadcrumb">
        <li class="breadcrumb-item">Home</li>
        <li class="breadcrumb-item active"><?= $hlm ?></li>
      </ol>
    </nav>
  </div>

  <?= $this->renderSection('content') ?>

</main>

<?= $this->include('components/footer') ?>

<script src="<?= base_url('NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

</body>
</html>