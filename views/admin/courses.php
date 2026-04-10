<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <h1 class="h4 mb-1 section-title">Courses (Admin)</h1>
        <p class="text-muted small mb-0">Add, edit, delete, or modify courses shown on the website.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-outline-secondary">Dashboard</a>
        <a href="<?= BASE_URL; ?>/?page=admin_activity" class="btn btn-sm btn-outline-secondary">User interactions</a>
        <a href="<?= BASE_URL; ?>/?page=admin_payments" class="btn btn-sm btn-outline-secondary">Payment gateway</a>
      </div>
    </div>
  </section>

  <section class="mb-3">
    <div class="d-flex justify-content-between align-items-center">
      <div class="d-flex align-items-center gap-2">
        <span class="small text-muted">Total courses:</span>
        <span class="fw-semibold small"><?= count($courses ?? []); ?></span>
      </div>
      <a href="<?= BASE_URL; ?>/?page=admin_course_create" class="btn btn-sm btn-primary">Add new course</a>
    </div>
  </section>

  <section>
    <div class="card shadow-sm border-0">
      <div class="card-body p-0">
        <?php if (!empty($courses)): ?>
          <div class="table-responsive">
            <table class="table table-sm mb-0 align-middle">
              <thead class="table-light">
                <tr>
                  <th scope="col">ID</th>
                  <th scope="col">Title</th>
                  <th scope="col">Category</th>
                  <th scope="col">Price</th>
                  <th scope="col">Status</th>
                  <th scope="col" class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($courses as $course): ?>
                  <tr>
                    <td class="small">#<?= (int)$course['id']; ?></td>
                    <td class="small"><?= htmlspecialchars($course['title']); ?></td>
                    <td class="small text-muted">
                      <?= !empty($course['category_name']) ? htmlspecialchars($course['category_name']) : '—'; ?>
                    </td>
                    <td class="small">₹<?= number_format((float)$course['price'], 2); ?></td>
                    <td class="small">
                      <span class="badge bg-<?= $course['status'] === 'active' ? 'success' : ($course['status'] === 'draft' ? 'secondary' : 'warning'); ?>">
                        <?= htmlspecialchars(ucfirst($course['status'])); ?>
                      </span>
                    </td>
                    <td class="small text-end">
                      <div class="btn-group btn-group-sm" role="group">
                        <a href="<?= BASE_URL; ?>/?page=course_detail&amp;id=<?= (int)$course['id']; ?>" class="btn btn-outline-secondary">View</a>
                        <a href="<?= BASE_URL; ?>/?page=admin_course_edit&amp;id=<?= (int)$course['id']; ?>" class="btn btn-outline-primary">Edit</a>
                        <a href="<?= BASE_URL; ?>/?page=admin_course_edit&amp;id=<?= (int)$course['id']; ?>" class="btn btn-outline-secondary">Modify</a>
                        <form method="post" action="<?= BASE_URL; ?>/?page=admin_course_delete" class="d-inline-block" onsubmit="return confirm('Delete this course?');">
                          <input type="hidden" name="id" value="<?= (int)$course['id']; ?>">
                          <button type="submit" class="btn btn-outline-danger">Delete</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php else: ?>
          <div class="p-3">
            <p class="small text-muted mb-0">No courses found. Click "Add new course" to create the first one.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
