<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <section class="mb-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
      <div>
        <h1 class="h4 mb-1 section-title">
          <?= $mode === 'edit' ? 'Edit course' : 'Add new course'; ?>
        </h1>
        <p class="text-muted small mb-0">Manage course details shown to students.</p>
      </div>
      <div class="d-flex flex-wrap gap-2">
        <a href="<?= BASE_URL; ?>/?page=admin" class="btn btn-sm btn-outline-secondary">Dashboard</a>
        <a href="<?= BASE_URL; ?>/?page=admin_courses" class="btn btn-sm btn-outline-secondary">Courses</a>
        <a href="<?= BASE_URL; ?>/?page=admin_activity" class="btn btn-sm btn-outline-secondary">User interactions</a>
      </div>
    </div>
  </section>

  <section>
    <div class="row justify-content-center">
      <div class="col-md-8 col-lg-7">
        <div class="card shadow-sm border-0">
          <div class="card-body p-4">
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger" role="alert">
                <?= htmlspecialchars($error); ?>
              </div>
            <?php elseif (!empty($success)): ?>
              <div class="alert alert-success" role="alert">
                <?= htmlspecialchars($success); ?>
              </div>
            <?php endif; ?>

            <form method="post" action="" autocomplete="on">
              <div class="mb-3">
                <label for="title" class="form-label">Title</label>
                <input type="text" class="form-control" id="title" name="title" required value="<?= htmlspecialchars($course['title'] ?? ''); ?>">
              </div>

              <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="4" required><?= htmlspecialchars($course['description'] ?? ''); ?></textarea>
              </div>

              <div class="row g-3 mb-3">
                <div class="col-sm-4">
                  <label for="price" class="form-label">Price (₹)</label>
                  <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required value="<?= htmlspecialchars((string)($course['price'] ?? '')); ?>">
                </div>
                <div class="col-sm-4">
                  <label for="sale_price" class="form-label">Sale price (₹)</label>
                  <input type="number" step="0.01" min="0" class="form-control" id="sale_price" name="sale_price" value="<?= htmlspecialchars((string)($course['sale_price'] ?? '')); ?>">
                </div>
                <div class="col-sm-4">
                  <label for="category_id" class="form-label">Category</label>
                  <select class="form-select" id="category_id" name="category_id">
                    <option value="0">None</option>
                    <?php foreach ($categories as $cat): ?>
                      <option value="<?= (int)$cat['id']; ?>" <?= (int)($course['category_id'] ?? 0) === (int)$cat['id'] ? 'selected' : ''; ?>>
                        <?= htmlspecialchars($cat['name']); ?>
                      </option>
                    <?php endforeach; ?>
                  </select>
                </div>
              </div>

              <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status">
                  <?php $currentStatus = $course['status'] ?? 'draft'; ?>
                  <option value="draft" <?= $currentStatus === 'draft' ? 'selected' : ''; ?>>Draft</option>
                  <option value="active" <?= $currentStatus === 'active' ? 'selected' : ''; ?>>Active</option>
                  <option value="inactive" <?= $currentStatus === 'inactive' ? 'selected' : ''; ?>>Inactive</option>
                </select>
              </div>

              <div class="mb-3">
                <label class="form-label">Course image</label>
                <p class="small text-muted mb-1">Image upload support can be wired to the existing <code>course_files</code> table or a dedicated column later. For now this is a placeholder section in the UI.</p>
              </div>

              <div class="d-grid gap-2 mt-3">
                <button type="submit" class="btn btn-primary">
                  <?= $mode === 'edit' ? 'Save changes' : 'Create course'; ?>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
