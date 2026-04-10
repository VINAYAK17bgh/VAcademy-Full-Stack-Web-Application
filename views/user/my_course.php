<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/navbar.php'; ?>

<main class="container py-4 py-md-5">
  <div class="row g-4">
    <div class="col-lg-8">
      <a href="<?= BASE_URL; ?>/?page=dashboard" class="btn btn-link btn-sm px-0 mb-2">&larr; Back to dashboard</a>
      <h1 class="h4 mb-2"><?= htmlspecialchars($course['title'] ?? ''); ?></h1>
      <p class="text-muted small mb-3">
        Purchased on
        <?php if (!empty($course['purchased_at'])): ?>
          <?= htmlspecialchars(date('d M Y', strtotime($course['purchased_at']))); ?>
        <?php else: ?>
          &mdash;
        <?php endif; ?>
      </p>
      <p class="text-muted mb-4"><?= nl2br(htmlspecialchars($course['description'] ?? '')); ?></p>
    </div>
    <div class="col-lg-4">
      <div class="card course-card border-0">
        <div class="card-body">
          <h2 class="h6 mb-3">Downloads & resources</h2>

          <?php if (!empty($files)): ?>
            <ul class="list-group list-group-flush">
              <?php foreach ($files as $file): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                  <div class="me-2">
                    <div class="small fw-semibold mb-1"><?= htmlspecialchars($file['file_type'] ?: 'File'); ?></div>
                    <div class="text-muted small">
                      Added on <?= htmlspecialchars(date('d M Y', strtotime($file['created_at']))); ?>
                    </div>
                  </div>
                  <?php if ((int)$file['is_downloadable'] === 1): ?>
                    <a href="<?= BASE_URL; ?>/?page=download_file&amp;id=<?= (int)$file['id']; ?>" class="btn btn-sm btn-outline-primary">Download</a>
                  <?php else: ?>
                    <span class="badge bg-secondary">View only</span>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else: ?>
            <p class="text-muted small mb-0">No downloadable files are attached to this course yet.</p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
<?php require __DIR__ . '/../partials/scripts.php'; ?>
