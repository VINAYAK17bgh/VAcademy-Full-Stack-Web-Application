<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="row g-3 align-items-center">
      <div class="col-md-8">
        <h1 class="h4 mb-1 section-title">Welcome back, <?= htmlspecialchars($user['name'] ?? 'Student'); ?></h1>
        <p class="text-muted small mb-0">Track your learning progress, recent purchases, and access your courses in one place.</p>
      </div>
      <div class="col-md-4 text-md-end">
        <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-primary btn-sm">Browse new courses</a>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="row g-3">
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Courses</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['totalCourses'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Orders</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['totalOrders'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Total spent</div>
            <div class="fw-bold fs-6 mb-0">₹<?= number_format((float)($stats['totalSpent'] ?? 0), 2); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card shadow-sm border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Last order</div>
            <div class="fw-bold fs-6 mb-0">
              <?php if (!empty($stats['lastOrderAt'])): ?>
                <?= htmlspecialchars(date('d M Y', strtotime($stats['lastOrderAt']))); ?>
              <?php else: ?>
                &mdash;
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0 section-title">Your courses</h2>
      <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-link btn-sm">Find more courses</a>
    </div>

    <div class="row g-3 g-md-4">
      <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
          <div class="col-12 col-sm-6 col-lg-4">
            <div class="card dashboard-course-card border-0 h-100">
              <div class="bg-image hover-overlay ripple">
                <div class="ratio ratio-16x9 bg-light"></div>
                <a href="<?= BASE_URL; ?>/?page=my_course&amp;id=<?= (int)$course['id']; ?>">
                  <div class="mask" style="background-color: rgba(0, 0, 0, 0.1);"></div>
                </a>
              </div>
              <div class="card-body d-flex flex-column">
                <h3 class="h6 mb-1"><?= htmlspecialchars($course['title']); ?></h3>
                <p class="text-muted small mb-2">
                  <?= htmlspecialchars(mb_strimwidth($course['description'], 0, 90, '...')); ?>
                </p>
                <p class="small text-muted mb-3">
                  Purchased on <?= htmlspecialchars(date('d M Y', strtotime($course['purchased_at']))); ?>
                </p>
                <div class="mt-auto d-flex justify-content-between align-items-center">
                  <span class="fw-bold small">₹<?= number_format((float)$course['price'], 2); ?></span>
                  <a href="<?= BASE_URL; ?>/?page=my_course&amp;id=<?= (int)$course['id']; ?>" class="btn btn-sm btn-primary">Access</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-light border" role="alert">
            You have not purchased any courses yet.
            <a href="<?= BASE_URL; ?>/?page=courses" class="alert-link">Browse courses</a> to start learning.
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
