<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <h1 class="h4 mb-3">Cart</h1>
  <p class="text-muted small mb-4">Review your selected courses before checkout.</p>

  <?php if (!empty($message)): ?>
    <div class="alert alert-info" role="alert">
      <?= htmlspecialchars($message); ?>
    </div>
  <?php endif; ?>

  <?php if (empty($cart)): ?>
    <div class="alert alert-light border" role="alert">
      Your cart is empty.
      <a href="<?= BASE_URL; ?>/?page=courses" class="alert-link">Browse courses</a> to get started.
    </div>
  <?php else: ?>
    <div class="table-responsive mb-3">
      <table class="table align-middle">
        <thead>
          <tr>
            <th scope="col">Course</th>
            <th scope="col" class="text-end">Price</th>
            <th scope="col" class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($cart as $item): ?>
            <tr>
              <td>
                <div class="fw-semibold small mb-1"><?= htmlspecialchars($item['title']); ?></div>
              </td>
              <td class="text-end">₹<?= number_format((float)$item['price'], 2); ?></td>
              <td class="text-end">
                <form method="post" action="<?= BASE_URL; ?>/?page=remove_from_cart" class="d-inline">
                  <input type="hidden" name="course_id" value="<?= (int)$item['id']; ?>">
                  <button type="submit" class="btn btn-sm btn-outline-danger">Remove</button>
                </form>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
      <div class="fw-semibold">Total: ₹<?= number_format((float)$total, 2); ?></div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-outline-secondary btn-sm">Continue browsing</a>
        <a href="<?= BASE_URL; ?>/?page=checkout" class="btn btn-primary btn-sm">Checkout</a>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
