<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <div class="mb-3">
        <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-link btn-sm px-0">&larr; Back to courses</a>
      </div>
      <h1 class="h3 mb-2"><?= htmlspecialchars($course['title'] ?? ''); ?></h1>
      <?php if (!empty($course['category_name'])): ?>
        <p class="text-muted small mb-2">Category: <?= htmlspecialchars($course['category_name']); ?></p>
      <?php endif; ?>
      <div class="ratio ratio-16x9 bg-light rounded mb-3"></div>
      <p class="text-muted mb-4">
        <?= nl2br(htmlspecialchars($course['description'] ?? '')); ?>
      </p>

      <?php if (!empty($files)): ?>
        <h2 class="h6 mb-2">What you get</h2>
        <ul class="list-unstyled small mb-0">
          <?php foreach ($files as $file): ?>
            <li class="mb-1">• <?= htmlspecialchars($file['file_type'] ?: 'File'); ?></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm border-0 sticky-top" style="top: 80px;">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <span class="fw-bold fs-4">₹<?= number_format((float)($course['price'] ?? 0), 2); ?></span>
          </div>
          <form method="post" action="<?= BASE_URL; ?>/?page=add_to_cart">
            <input type="hidden" name="course_id" value="<?= (int)($course['id'] ?? 0); ?>">
            <div class="d-grid gap-2 mb-3">
              <button type="submit" class="btn btn-primary">Add to cart</button>
            </div>
          </form>
          <p class="small text-muted mb-0">
            Instant access to all included files after purchase. Learn at your own pace on any device.
          </p>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
