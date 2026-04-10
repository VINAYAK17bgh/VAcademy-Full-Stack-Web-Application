<?php
?>
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?= Auth::check() ? BASE_URL . '/?page=dashboard' : BASE_URL; ?>"><?= APP_NAME; ?></a>
    <button class="navbar-toggler" type="button" data-mdb-toggle="collapse" data-mdb-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="mainNavbar">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link" href="<?= BASE_URL; ?>">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= BASE_URL; ?>/?page=courses">Courses</a>
        </li>
      </ul>
      <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-outline-secondary js-theme-toggle">Theme</button>
        <?php if (Auth::check()): ?>
          <?php if (Auth::isAdmin()): ?>
            <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-warning">Admin</a>
          <?php endif; ?>
          <a href="<?= BASE_URL; ?>/?page=dashboard" class="btn btn-sm btn-outline-primary">Dashboard</a>
          <a href="<?= BASE_URL; ?>/?page=profile" class="btn btn-sm btn-outline-secondary">Profile</a>
          <a href="<?= BASE_URL; ?>/?page=logout" class="btn btn-sm btn-primary">Logout</a>
        <?php else: ?>
          <a href="<?= BASE_URL; ?>/?page=login" class="btn btn-sm btn-outline-primary">Login</a>
          <a href="<?= BASE_URL; ?>/?page=register" class="btn btn-sm btn-primary">Sign up</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<nav class="navbar navbar-light bg-white border-top d-lg-none fixed-bottom">
  <div class="container d-flex justify-content-around">
    <a class="nav-link text-center small" href="<?= BASE_URL; ?>">
      <span>Home</span>
    </a>
    <a class="nav-link text-center small" href="<?= BASE_URL; ?>/?page=courses">
      <span>Courses</span>
    </a>
    <a class="nav-link text-center small" href="<?= BASE_URL; ?>/?page=cart">
      <span>Cart</span>
    </a>
    <?php if (Auth::check() && Auth::isAdmin()): ?>
      <a class="nav-link text-center small" href="<?= BASE_URL; ?>/?page=admin">
        <span>Admin</span>
      </a>
    <?php else: ?>
      <a class="nav-link text-center small" href="<?= BASE_URL; ?>/?page=profile">
        <span>Profile</span>
      </a>
    <?php endif; ?>
  </div>
</nav>
