<?= $this->include('components/header'); ?>
<?= $this->include('components/sidebar'); ?>

<main id="main" class="main">

    <h2>Profil Pengguna</h2>

    <ul>
        <li>Username: <?= $username ?></li>
        <li>Role: <?= $role ?></li>
        <li>Email: <?= $email ?></li>
        <li>Waktu Login: <?= $login_time ?></li>
        <li>Status Login: <?= $status ?></li>
    </ul>

</main>

<?= $this->include('components/footer'); ?>