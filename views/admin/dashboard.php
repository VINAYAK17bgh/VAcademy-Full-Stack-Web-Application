<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <h1 class="h4 mb-1 section-title">Admin Dashboard</h1>
        <p class="text-muted small mb-0">Overview of website activity, courses, and users.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-outline-primary">Dashboard</a>
        <a href="<?= BASE_URL; ?>/?page=admin_courses" class="btn btn-sm btn-outline-secondary">Courses</a>
        <a href="<?= BASE_URL; ?>/?page=admin_activity" class="btn btn-sm btn-outline-secondary">User interactions</a>
        <a href="<?= BASE_URL; ?>/?page=admin_payments" class="btn btn-sm btn-outline-secondary">Payment gateway</a>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="row g-3 g-md-4">
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Users</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['totalUsers'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Active students</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['activeStudents'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Courses</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['totalCourses'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Active courses</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['activeCourses'] ?? 0); ?></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <div class="row g-3 g-md-4">
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Total orders</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['totalOrders'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-6 col-md-3">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Paid orders</div>
            <div class="fw-bold fs-5 mb-0"><?= (int)($stats['paidOrders'] ?? 0); ?></div>
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="card stat-card border-0 h-100">
          <div class="card-body py-3">
            <div class="small text-muted mb-1">Total revenue</div>
            <div class="fw-bold fs-4 mb-0">₹<?= number_format((float)($stats['totalRevenue'] ?? 0), 2); ?></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section>
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h2 class="h5 mb-0 section-title">Recent orders</h2>
      <a href="<?= BASE_URL; ?>/?page=admin_activity" class="btn btn-link btn-sm">View all activity</a>
    </div>

    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <?php if (!empty($recentOrders)): ?>
          <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">Order</th>
                  <th scope="col">User</th>
                  <th scope="col">Amount</th>
                  <th scope="col">Status</th>
                  <th scope="col">Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentOrders as $order): ?>
                  <tr>
                    <td class="small">#<?= htmlspecialchars($order['order_number']); ?></td>
                    <td class="small">
                      <?= htmlspecialchars($order['user_name']); ?><br>
                      <span class="text-muted"><?= htmlspecialchars($order['user_email']); ?></span>
                    </td>
                    <td class="small">₹<?= number_format((float)$order['total_amount'], 2); ?></td>
                    <td class="small">
                      <span class="badge bg-<?= $order['status'] === 'paid' ? 'success' : ($order['status'] === 'failed' ? 'danger' : 'secondary'); ?>">
                        <?= htmlspecialchars(ucfirst($order['status'])); ?>
                      </span>
                    </td>
                    <td class="small text-muted">
                      <?= htmlspecialchars(date('d M Y, H:i', strtotime($order['created_at']))); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="p-3">
            <p class="small text-muted mb-0">No orders yet.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
