<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<div class="pagetitle">
  <h1>Profile</h1>
</div>

<section class="section">
<div class="card">
<div class="card-body">
<h5 class="card-title">Profil Pengguna</h5>

<ul>
    <li><b>Username:</b> <?= session()->get('username') ?></li>
    <li><b>Role:</b> <?= session()->get('role') ?></li>
    <li><b>Email:</b> <?= session()->get('email') ?></li>
    <li><b>Waktu Login:</b> <?= session()->get('login_time') ?></li>
    <li><b>Status Login:</b> Sudah Login</li>
</ul>

</div>
</div>
</section>

<?= $this->endSection() ?>