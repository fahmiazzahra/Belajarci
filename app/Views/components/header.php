<header id="header" class="header fixed-top d-flex align-items-center">

  <div class="d-flex align-items-center justify-content-between">
    <a href="<?= base_url('/profile') ?>" class="logo d-flex align-items-center">
      <img src="<?= base_url()?>NiceAdmin/assets/img/logo.png" alt="">
      <span class="d-none d-lg-block">Toko</span>
    </a>
    <i class="bi bi-list toggle-sidebar-btn"></i>
  </div>

  <!-- Search -->
  <div class="search-bar">
    <form class="search-form d-flex align-items-center">
      <input type="text" placeholder="Search">
      <button type="submit"><i class="bi bi-search"></i></button>
    </form>
  </div>

  <!-- Navbar -->
  <nav class="header-nav ms-auto">
    <ul class="d-flex align-items-center">

      <!-- Notifications -->
      <li class="nav-item dropdown">
        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-bell"></i>
          <span class="badge bg-primary badge-number">4</span>
        </a>
      </li>

      <!-- Messages -->
      <li class="nav-item dropdown">
        <a class="nav-link nav-icon" href="#" data-bs-toggle="dropdown">
          <i class="bi bi-chat-left-text"></i>
          <span class="badge bg-success badge-number">3</span>
        </a>
      </li>

      <!-- PROFILE (INI YANG PENTING) -->
      <li class="nav-item dropdown pe-3">

        <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
          
          <!-- FOTO -->
          <img src="<?= base_url()?>NiceAdmin/assets/img/formal.jpg" 
               alt="Profile" 
               class="rounded-circle"
               style="width:40px;height:40px;object-fit:cover;">

          <!-- NAMA -->
          <span class="d-none d-md-block dropdown-toggle ps-2">
            <?= session()->get('username'); ?> (<?= session()->get('role'); ?>)
          </span>

        </a>

        <!-- DROPDOWN -->
        <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">

          <li class="dropdown-header">
            <h6><?= session()->get('username'); ?></h6>
            <span><?= session()->get('role'); ?></span>
          </li>

          <li><hr class="dropdown-divider"></li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('/profile') ?>">
              <i class="bi bi-person"></i>
              <span>My Profile</span>
            </a>
          </li>

          <li><hr class="dropdown-divider"></li>

          <li>
            <a class="dropdown-item d-flex align-items-center" href="<?= base_url('/logout') ?>">
              <i class="bi bi-box-arrow-right"></i>
              <span>Logout</span>
            </a>
          </li>

        </ul>
      </li>

    </ul>
  </nav>

</header>