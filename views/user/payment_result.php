<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
      <div class="card shadow-sm border-0">
        <div class="card-body p-4">
          <?php if (!empty($success)): ?>
            <h1 class="h5 mb-3">Payment successful</h1>
            <p class="text-muted small mb-3">Thank you for your purchase.</p>
            <div class="alert alert-success" role="alert">
              <?= htmlspecialchars($message ?? 'Your order has been confirmed.'); ?>
            </div>
            <?php if (!empty($order['order_number'])): ?>
              <p class="small mb-2">Order number: <strong><?= htmlspecialchars($order['order_number']); ?></strong></p>
            <?php endif; ?>
            <a href="<?= BASE_URL; ?>/?page=dashboard" class="btn btn-primary btn-sm">Go to dashboard</a>
          <?php else: ?>
            <h1 class="h5 mb-3">Payment failed</h1>
            <p class="text-muted small mb-3">We could not confirm your payment.</p>
            <div class="alert alert-danger" role="alert">
              <?= htmlspecialchars($message ?? 'Something went wrong while processing your payment.'); ?>
            </div>
            <a href="<?= BASE_URL; ?>/?page=cart" class="btn btn-outline-secondary btn-sm">Back to cart</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
