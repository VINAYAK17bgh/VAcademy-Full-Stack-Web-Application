<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-5 hero-section">
    <div class="row align-items-center g-4">
      <div class="col-md-6">
        <div class="hero-kicker mb-3">
          <span>New</span>
          <span>Digital learning platform</span>
        </div>
        <h1 class="display-5 fw-bold mb-3">Learn anything, anytime with <?= APP_NAME; ?></h1>
        <p class="lead mb-4">Digital courses, notes, and study materials curated for modern learners. Access your content instantly after purchase.</p>
        <div class="d-flex flex-wrap gap-2">
          <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-primary btn-lg">Explore Courses</a>
          <a href="<?= BASE_URL; ?>/?page=login" class="btn btn-outline-primary btn-lg">Login</a>
        </div>
      </div>
      <div class="col-md-6">
        <div class="card glass-card border-0 overflow-hidden">
          <div class="card-body">
            <div class="d-flex flex-column gap-3">
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <div class="fw-semibold">Mobile-first learning</div>
                  <div class="text-muted small">Scroll, tap, and learn with an app-like experience.</div>
                </div>
                <span class="badge badge-soft-primary rounded-pill">New</span>
              </div>
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <div class="fw-semibold">Secure downloads</div>
                  <div class="text-muted small">Access PDFs, notes, and videos anytime.</div>
                </div>
                <span class="badge bg-success rounded-pill">Instant</span>
              </div>
              <div class="d-flex align-items-center justify-content-between">
                <div>
                  <div class="fw-semibold">Smart dashboard</div>
                  <div class="text-muted small">Track orders and purchased materials.</div>
                </div>
                <span class="badge bg-info rounded-pill">Student</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-xl-8">
        <div class="card blog-card border-0 h-100">
          <div class="card-body p-4 p-md-5">
            <h2 class="h4 section-title mb-3">Institute Blog</h2>
            <p class="mb-3 text-muted">
              The Master Rameshwar Dutt Sharma Educational and Charitable Trust, registered in Delhi, is dedicated to advancing education and supporting charitable initiatives across India.
            </p>
            <p class="mb-0 text-muted">
              The Trust manages the SSYCRC institute and publishes two research journals: 
              <strong>PESY</strong> and <strong>3R - Research Reaction and Resolution</strong>. These publications focus on promoting academic excellence in education and sports. Through its various programs, the Trust is committed to uplifting communities and fostering educational development throughout the country.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 section-title mb-0">About the Trustees</h2>
    </div>
    <div class="row g-3 g-md-4">
      <div class="col-12 col-md-4">
        <div class="card trustee-card text-center h-100">
          <div class="card-body py-4 px-3 px-md-4">
            <h3 class="h6 mb-1">Dr. Sudhir Kumar Sharma</h3>
            <p class="text-muted small mb-0">Trustee</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card trustee-card text-center h-100">
          <div class="card-body py-4 px-3 px-md-4">
            <h3 class="h6 mb-1">Mr. Pankaj Sharma</h3>
            <p class="text-muted small mb-0">Trustee</p>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-4">
        <div class="card trustee-card text-center h-100">
          <div class="card-body py-4 px-3 px-md-4">
            <h3 class="h6 mb-1">Ms. Ruby Sharma</h3>
            <p class="text-muted small mb-0">Trustee</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h4 mb-0">Featured Courses</h2>
      <a href="<?= BASE_URL; ?>/?page=courses" class="btn btn-link">View all</a>
    </div>
    <div class="row g-3 g-md-4">
      <?php if (!empty($courses)): ?>
        <?php foreach ($courses as $course): ?>
          <div class="col-12 col-sm-6 col-md-4 col-lg-3">
            <div class="card course-card border-0 h-100">
              <div class="bg-image hover-overlay ripple">
                <div class="ratio ratio-16x9 bg-light"></div>
                <a href="<?= BASE_URL; ?>/?page=course_detail&id=<?= (int)$course['id']; ?>">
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
                  <a href="<?= BASE_URL; ?>/?page=course_detail&id=<?= (int)$course['id']; ?>" class="btn btn-sm btn-primary">View</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12">
          <div class="alert alert-light border d-flex align-items-center" role="alert">
            <div>No courses available yet. Sign in as admin later to add your first course.</div>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
