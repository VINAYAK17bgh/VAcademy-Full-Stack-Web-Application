<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h4 mb-3">Profile</h1>
          <p class="text-muted small mb-4">Update your account details.</p>

          <?php if (!empty($error)): ?>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($error); ?>
            </div>
          <?php elseif (!empty($success)): ?>
            <div class="alert alert-success" role="alert">
              <?= htmlspecialchars($success); ?>
            </div>
          <?php endif; ?>

          <form method="post" action="<?= BASE_URL; ?>/?page=profile" autocomplete="on">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input type="text" class="form-control" id="name" name="name" required value="<?= htmlspecialchars($user['name'] ?? ''); ?>">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($user['email'] ?? ''); ?>">
            </div>

            <hr class="my-4">
            <p class="small text-muted mb-3">Change password (optional)</p>

            <div class="mb-3">
              <label for="current_password" class="form-label">Current password</label>
              <input type="password" class="form-control" id="current_password" name="current_password" placeholder="Required if you change your password">
            </div>
            <div class="mb-3">
              <label for="new_password" class="form-label">New password</label>
              <input type="password" class="form-control" id="new_password" name="new_password">
            </div>
            <div class="mb-3">
              <label for="new_password_confirm" class="form-label">Confirm new password</label>
              <input type="password" class="form-control" id="new_password_confirm" name="new_password_confirm">
            </div>

            <div class="d-grid gap-2 mt-3">
              <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
