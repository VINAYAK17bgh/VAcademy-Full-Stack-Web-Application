<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
      <div>
        <h1 class="h4 mb-1 section-title">Courses</h1>
        <p class="text-muted small mb-0">Browse all available courses and study materials.</p>
      </div>
      <form class="d-flex flex-wrap gap-2" method="get" action="<?= BASE_URL; ?>/">
        <input type="hidden" name="page" value="courses">
        <div class="input-group input-group-sm" style="min-width: 220px;">
          <span class="input-group-text bg-light border-end-0">Search</span>
          <input type="text" class="form-control border-start-0" name="q" placeholder="Course title" value="<?= htmlspecialchars($q ?? ''); ?>">
        </div>
        <select class="form-select form-select-sm" name="category">
          <option value="0">All categories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id']; ?>" <?= isset($selectedCategory) && (int)$selectedCategory === (int)$cat['id'] ? 'selected' : ''; ?>
            ><?= htmlspecialchars($cat['name']); ?></option>
          <?php endforeach; ?>
        </select>
        <select class="form-select form-select-sm" name="sort">
          <option value="newest" <?= ($sort ?? '') === 'newest' ? 'selected' : ''; ?>>Newest</option>
          <option value="price_low_high" <?= ($sort ?? '') === 'price_low_high' ? 'selected' : ''; ?>>Price: low to high</option>
          <option value="price_high_low" <?= ($sort ?? '') === 'price_high_low' ? 'selected' : ''; ?>>Price: high to low</option>
        </select>
        <button type="submit" class="btn btn-sm btn-primary">Apply</button>
      </form>
    </div>
  </section>

  <section>
    <div class="row g-3 g-md-4">
      <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card course-card border-0 h-100">
              <div class="bg-image hover-overlay ripple">
                <div class="ratio ratio-16x9 bg-light"></div>
                <a href="<?= BASE_URL; ?>/?page=course_detail&amp;id=<?= (int)$course['id']; ?>">
                  <div class="mask" style="background-color: rgba(0, 0, 0, 0.1);"></div>
                </a>
              </div>
              <div class="card-body d-flex flex-column">
                <h5 class="card-title mb-2"><?= htmlspecialchars($course['title']); ?></h5>
                <p class="card-text text-muted small mb-3">
                  <?= htmlspecialchars(mb_strimwidth($course['description'], 0, 90, '...')); ?>
                </p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <span class="fw-bold">₹<?= number_format((float)$course['price'], 2); ?></span>
                  <a href="<?= BASE_URL; ?>/?page=course_detail&amp;id=<?= (int)$course['id']; ?>" class="btn btn-sm btn-primary">View</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-light border" role="alert">
            No courses found. Try adjusting your filters.
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
