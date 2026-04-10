<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <h1 class="h4 mb-1 section-title">User interactions</h1>
        <p class="text-muted small mb-0">Recent orders and support activity from users.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-outline-secondary">Dashboard</a>
        <a href="<?= BASE_URL; ?>/?page=admin_courses" class="btn btn-sm btn-outline-secondary">Courses</a>
        <a href="<?= BASE_URL; ?>/?page=admin_payments" class="btn btn-sm btn-outline-secondary">Payment gateway</a>
      </div>
    </div>
  </section>

  <section class="mb-4">
    <h2 class="h6 mb-3">Recent orders</h2>
    <div class="card shadow-sm border-0 mb-3">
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

  <section>
    <h2 class="h6 mb-3">Support tickets</h2>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <?php if (!empty($recentTickets)): ?>
          <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">Ticket</th>
                  <th scope="col">User</th>
                  <th scope="col">Subject</th>
                  <th scope="col">Status</th>
                  <th scope="col">Priority</th>
                  <th scope="col">Created</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentTickets as $ticket): ?>
                  <tr>
                    <td class="small">#<?= (int)$ticket['id']; ?></td>
                    <td class="small">
                      <?= htmlspecialchars($ticket['user_name']); ?><br>
                      <span class="text-muted"><?= htmlspecialchars($ticket['user_email']); ?></span>
                    </td>
                    <td class="small"><?= htmlspecialchars($ticket['subject']); ?></td>
                    <td class="small">
                      <span class="badge bg-secondary">
                        <?= htmlspecialchars(ucfirst($ticket['status'])); ?>
                      </span>
                    </td>
                    <td class="small">
                      <span class="badge bg-<?= $ticket['priority'] === 'high' ? 'danger' : ($ticket['priority'] === 'medium' ? 'warning' : 'secondary'); ?>">
                        <?= htmlspecialchars(ucfirst($ticket['priority'])); ?>
                      </span>
                    </td>
                    <td class="small text-muted">
                      <?= htmlspecialchars(date('d M Y, H:i', strtotime($ticket['created_at']))); ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="p-3">
            <p class="small text-muted mb-0">No support tickets yet.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
