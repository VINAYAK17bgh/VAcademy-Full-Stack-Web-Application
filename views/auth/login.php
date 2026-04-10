<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container auth-layout auth-login d-flex align-items-center py-4 py-md-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card auth-card border-0">
        <div class="card-body p-4">
          <h1 class="h4 mb-3 text-center">Login</h1>
          <p class="text-muted small text-center mb-4">Access your courses and study materials.</p>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($error); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?= BASE_URL; ?>/?page=login" autocomplete="on">
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($email ?? ''); ?>">
            </div>
            <div class="mb-3">
              <div class="d-flex justify-content-between align-items-center">
                <label for="password" class="form-label mb-0">Password</label>
              </div>
              <input type="password" class="form-control" id="password" name="password" required>
            </div>
            <div class="d-grid gap-2">
              <button type="submit" class="btn btn-primary">Login</button>
            </div>
          </form>

          <p class="small text-center text-muted mt-3 mb-0">
            Don't have an account?
            <a href="<?= BASE_URL; ?>/?page=register">Sign up</a>
          </p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
