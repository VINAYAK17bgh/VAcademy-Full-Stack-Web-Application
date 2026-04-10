<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <h1 class="h5 mb-3">Checkout unavailable</h1>
          <p class="text-muted small mb-3">We could not start the payment process.</p>
          <div class="alert alert-warning" role="alert">
            <?= htmlspecialchars($message ?? 'An unexpected error occurred.'); ?>
          </div>
          <a href="<?= BASE_URL; ?>/?page=cart" class="btn btn-outline-secondary btn-sm">Back to cart</a>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
