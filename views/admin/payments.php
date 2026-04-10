<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <h1 class="h4 mb-1 section-title">Payment gateway</h1>
        <p class="text-muted small mb-0">Configure payment gateway settings (UI only, not functional yet).</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-outline-secondary">Dashboard</a>
        <a href="<?= BASE_URL; ?>/?page=admin_courses" class="btn btn-sm btn-outline-secondary">Courses</a>
        <a href="<?= BASE_URL; ?>/?page=admin_activity" class="btn btn-sm btn-outline-secondary">User interactions</a>
      </div>
    </div>
  </section>

  <section>
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-6">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <h2 class="h6 mb-3">Razorpay configuration</h2>
            <p class="small text-muted mb-3">
              This section is a placeholder for future payment configuration. The fields below are for UI only and do not change your live payment settings.
            </p>

            <form>
              <div class="mb-3">
                <label for="rz_key_id" class="form-label">Key ID</label>
                <input type="text" class="form-control" id="rz_key_id" placeholder="rzp_test_xxxxxxxx" disabled>
              </div>

              <div class="mb-3">
                <label for="rz_key_secret" class="form-label">Key secret</label>
                <input type="password" class="form-control" id="rz_key_secret" value="" disabled>
              </div>

              <div class="mb-3">
                <label for="rz_currency" class="form-label">Currency</label>
                <input type="text" class="form-control" id="rz_currency" value="INR" disabled>
              </div>

              <div class="alert alert-info small" role="alert">
                Payment gateway configuration will be implemented later. For now, please continue to manage Razorpay keys directly in the configuration files.
              </div>

              <div class="d-grid gap-2">
                <button type="button" class="btn btn-primary" disabled>Save settings</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
