<?php
/**
 * Reusable pagination helpers.
 */

if (!function_exists('paginate')) {
  function paginate(array $items, int $perPage = 10): array
  {
    $total      = count($items);
    $totalPages = max(1, (int) ceil($total / $perPage));
    $page       = min(max(1, (int) ($_GET['page'] ?? 1)), $totalPages);

    return [
      'items'      => array_slice($items, ($page - 1) * $perPage, $perPage),
      'page'       => $page,
      'perPage'    => $perPage,
      'total'      => $total,
      'totalPages' => $totalPages,
    ];
  }
}

if (!function_exists('render_pagination')) {
  function render_pagination(array $pg): void
  {
    $page       = $pg['page'];
    $totalPages = $pg['totalPages'];

    if ($pg['total'] <= $pg['perPage']) {
      return; // everything fits on one page
    }

    // keep other query params (dentist_id, filter, active, inactive)
    $link = function (int $p): string {
      $query = $_GET;
      $query['page'] = $p;
      return '?' . htmlspecialchars(http_build_query($query));
    };

    $start = max(1, $page - 2);
    $end   = min($totalPages, $page + 2);
    $from  = ($page - 1) * $pg['perPage'] + 1;
    $to    = min($page * $pg['perPage'], $pg['total']);
?>
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
      <small class="text-muted">Showing <?= $from ?>–<?= $to ?> of <?= $pg['total'] ?></small>

      <nav aria-label="Page navigation">
        <ul class="pagination pagination-sm mb-0">
          <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $link($page - 1) ?>" aria-label="Previous"
              <?= $page <= 1 ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
              <i class="bi bi-chevron-left"></i>
            </a>
          </li>

          <?php if ($start > 1): ?>
            <li class="page-item"><a class="page-link" href="<?= $link(1) ?>">1</a></li>
            <?php if ($start > 2): ?>
              <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
          <?php endif; ?>

          <?php for ($i = $start; $i <= $end; $i++): ?>
            <li class="page-item <?= $i === $page ? 'active' : '' ?>">
              <a class="page-link" href="<?= $link($i) ?>"
                <?= $i === $page ? 'aria-current="page"' : '' ?>><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <?php if ($end < $totalPages): ?>
            <?php if ($end < $totalPages - 1): ?>
              <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <li class="page-item"><a class="page-link" href="<?= $link($totalPages) ?>"><?= $totalPages ?></a></li>
          <?php endif; ?>

          <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $link($page + 1) ?>" aria-label="Next"
              <?= $page >= $totalPages ? 'tabindex="-1" aria-disabled="true"' : '' ?>>
              <i class="bi bi-chevron-right"></i>
            </a>
          </li>
        </ul>
      </nav>
    </div>
<?php
  }
}