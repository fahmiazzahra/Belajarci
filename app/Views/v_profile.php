<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="section">
<div class="card">
<div class="card-body">

<!-- JUDUL BESAR -->
<h3 class="mt-3 mb-4">Profil Pengguna</h3>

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