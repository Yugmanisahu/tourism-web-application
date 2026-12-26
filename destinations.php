<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pdo = get_db();
$q = trim((string) ($_GET['q'] ?? ''));
$category = trim((string) ($_GET['category'] ?? ''));
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float) $_GET['max_price'] : null;
$sort = (string) ($_GET['sort'] ?? 'featured');

$conditions = [];
$params = [];

if ($q !== '') {
    $conditions[] = '(d.title LIKE :q1 OR d.location LIKE :q2 OR d.state LIKE :q3 OR d.short_description LIKE :q4)';
    $like = '%' . $q . '%';
    $params['q1'] = $like;
    $params['q2'] = $like;
    $params['q3'] = $like;
    $params['q4'] = $like;
}

if ($category !== '' && in_array($category, destination_categories(), true)) {
    $conditions[] = 'd.category = :category';
    $params['category'] = $category;
}

if ($maxPrice !== null && $maxPrice > 0) {
    $conditions[] = 'd.price_per_person <= :max_price';
    $params['max_price'] = $maxPrice;
}

$orderBy = match ($sort) {
    'price_asc' => 'd.price_per_person ASC',
    'price_desc' => 'd.price_per_person DESC',
    'duration_asc' => 'd.duration_days ASC',
    default => 'd.is_featured DESC, d.id ASC',
};

$sql = 'SELECT d.*, COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating, COUNT(r.id) AS review_count
        FROM destinations d
        LEFT JOIN reviews r ON r.destination_id = d.id';

if ($conditions) {
    $sql .= ' WHERE ' . implode(' AND ', $conditions);
}

$sql .= ' GROUP BY d.id ORDER BY ' . $orderBy;
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$destinations = $stmt->fetchAll();

$pageTitle = 'Explore Destinations — WanderIndia';
$activePage = 'destinations';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
      <h1 class="fw-bold mb-1">Explore Destinations</h1>
      <p class="text-muted mb-0">Showing <?= count($destinations) ?> curated itinerary option(s).</p>
    </div>
  </div>

  <form method="get" class="card border-0 shadow-sm p-3 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label small fw-semibold" for="q-input">Search</label>
        <input id="q-input" type="text" name="q" value="<?= e($q) ?>" class="form-control" placeholder="City, state, or keyword">
      </div>
      <div class="col-md-3">
        <label class="form-label small fw-semibold" for="cat-select">Category</label>
        <select id="cat-select" name="category" class="form-select">
          <option value="">All Categories</option>
          <?php foreach (destination_categories() as $cat): ?>
            <option value="<?= e($cat) ?>" <?= $category === $cat ? 'selected' : '' ?>><?= e($cat) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold" for="price-input">Max Budget (₹)</label>
        <input id="price-input" type="number" name="max_price" value="<?= $maxPrice !== null ? e((string) $maxPrice) : '' ?>" min="500" step="500" class="form-control" placeholder="e.g., 10000">
      </div>
      <div class="col-md-2">
        <label class="form-label small fw-semibold" for="sort-select">Sort By</label>
        <select id="sort-select" name="sort" class="form-select">
          <option value="featured" <?= $sort === 'featured' ? 'selected' : '' ?>>Featured</option>
          <option value="price_asc" <?= $sort === 'price_asc' ? 'selected' : '' ?>>Price: Low to High</option>
          <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Price: High to Low</option>
          <option value="duration_asc" <?= $sort === 'duration_asc' ? 'selected' : '' ?>>Shortest Trip</option>
        </select>
      </div>
      <div class="col-md-1 d-grid">
        <button type="submit" class="btn btn-primary" aria-label="Apply filters"><i class="bi bi-funnel-fill"></i></button>
      </div>
    </div>
  </form>

  <?php if (!$destinations): ?>
    <div class="card border-0 shadow-sm p-5 text-center">
      <i class="bi bi-compass fs-1 text-muted mb-2"></i>
      <h5>No destinations match your filters</h5>
      <p class="text-muted">Try clearing your search term or raising your budget.</p>
      <a href="<?= e(base_url('destinations.php')) ?>" class="btn btn-outline-primary btn-sm mx-auto">Reset Filters</a>
    </div>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($destinations as $item): ?>
        <div class="col-md-6 col-lg-4">
          <article class="destination-card h-100 d-flex flex-column">
            <div class="position-relative">
              <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['title']) ?>" class="destination-img" loading="lazy">
              <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 category-pill"><?= e($item['category']) ?></span>
            </div>
            <div class="p-3 d-flex flex-column flex-grow-1">
              <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
                <span><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($item['location']) ?>, <?= e($item['state']) ?></span>
                <span><i class="bi bi-star-fill text-warning me-1"></i><?= $item['review_count'] > 0 ? e((string) $item['avg_rating']) . ' (' . (int) $item['review_count'] . ')' : 'New' ?></span>
              </div>
              <h5 class="fw-bold mb-2"><?= e($item['title']) ?></h5>
              <p class="text-muted small flex-grow-1"><?= e($item['short_description']) ?></p>
              <div class="small text-secondary mb-2">
                <i class="bi bi-calendar3 me-1"></i>Best time: <?= e($item['best_season']) ?>
              </div>
              <div class="d-flex justify-content-between align-items-center pt-2 border-top">
                <div>
                  <span class="fw-bold text-primary fs-5"><?= e(format_inr((float) $item['price_per_person'])) ?></span>
                  <span class="text-muted small">/ <?= (int) $item['duration_days'] ?> days</span>
                </div>
                <a href="<?= e(base_url('destination.php?slug=' . urlencode($item['slug']))) ?>" class="btn btn-sm btn-primary">View Trip</a>
              </div>
            </div>
          </article>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
