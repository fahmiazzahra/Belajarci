<?= $this->extend('layout_clear') ?>
<?= $this->section('content') ?>

<section class="section register min-vh-100 d-flex flex-column align-items-center justify-content-center py-4">
<div class="container">
<div class="row justify-content-center">
<div class="col-lg-4 col-md-6 d-flex flex-column align-items-center justify-content-center">

<!-- LOGO -->
<div class="d-flex justify-content-center py-4">
  <a href="/" class="logo d-flex align-items-center w-auto">
    <img src="<?= base_url()?>NiceAdmin/assets/img/logo.png" alt="">
    <span class="d-none d-lg-block">Toko</span>
  </a>
</div>

<!-- CARD LOGIN -->
<div class="card mb-3">
<div class="card-body">

<div class="pt-4 pb-2">
<h5 class="card-title text-center pb-0 fs-4">Login</h5>
<p class="text-center small">Masukkan username & password</p>
</div>

<?php if (session()->getFlashdata('failed')): ?>
<div class="alert alert-danger">
<?= session()->getFlashdata('failed') ?>
</div>
<?php endif; ?>

<form method="post" action="/login">
<div class="col-12 mb-2">
<label>Username</label>
<input type="text" name="username" class="form-control" required>
</div>

<div class="col-12 mb-3">
<label>Password</label>
<input type="password" name="password" class="form-control" required>
</div>

<button class="btn btn-primary w-100">Login</button>
</form>

</div>
</div>

<!-- FOOTER LOGIN -->
<div class="credits text-center mt-3">
  Designed by <a href="https://bootstrapmade.com/">BootstrapMade</a>
</div>

</div>
</div>
</div>
</section>

<?= $this->endSection() ?>