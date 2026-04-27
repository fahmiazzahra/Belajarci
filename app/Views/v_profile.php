<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<section class="section">
  <div class="row">
    <div class="col-lg-12">

      <div class="card">
        <div class="card-body">

          <!-- 🔥 PROFILE (BIRU + BOLD + FONT BENAR) -->
          <h5 class="card-title" style="color:#012970; font-weight:600;">
            Profile
          </h5>

          <!-- 🔥 PROFIL PENGGUNA (LEBIH BESAR, TIDAK BOLD) -->
         <h3 style="
  font-weight:400;
  color:#444;
  margin-top:8px;
  margin-bottom:12px;
">
  Profil Pengguna
</h3>

          <ul style="line-height:1.9; margin-bottom:0;">
            <li><b>Username:</b> <?= session()->get('username') ?></li>
            <li><b>Role:</b> <?= session()->get('role') ?></li>
            <li><b>Email:</b> <?= session()->get('email') ?></li>
            <li><b>Waktu Login:</b> <?= session()->get('login_time') ?></li>
            <li><b>Status Login:</b> Sudah Login</li>
          </ul>

        </div>
      </div>

    </div>
  </div>
</section>

<?= $this->endSection() ?>