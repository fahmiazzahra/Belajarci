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

  <title>- Toko - <?= $hlm ?></title>

  <!-- CSS NiceAdmin -->
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url()?>NiceAdmin/assets/css/style.css" rel="stylesheet">
</head>

<!-- ✅ FIX FLEX BIAR FOOTER NEMPEL -->
<body class="d-flex flex-column min-vh-100">

<!-- ✅ MAIN DIBUAT FLEX -->
<main class="flex-fill">
  <?= $this->renderSection('content') ?>
</main>

<!-- ✅ FOOTER FIX -->
<footer id="footer" class="footer text-center py-3 bg-light">
  <div class="copyright">
    &copy; Copyright <strong><span>Toko</span></strong>
  </div>
  <div class="credits">
    Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
  </div>
</footer>

<!-- JS -->
<script src="<?= base_url()?>NiceAdmin/assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>