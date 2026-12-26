<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pdo = get_db();
$featured = $pdo->query(
    'SELECT d.*, COALESCE(ROUND(AVG(r.rating), 1), 0) AS avg_rating, COUNT(r.id) AS review_count
     FROM destinations d
     LEFT JOIN reviews r ON r.destination_id = d.id
     WHERE d.is_featured = 1
     GROUP BY d.id
     ORDER BY d.id ASC
     LIMIT 6'
)->fetchAll();

$totalDestinations = (int) $pdo->query('SELECT COUNT(*) FROM destinations')->fetchColumn();
$totalStates = (int) $pdo->query('SELECT COUNT(DISTINCT state) FROM destinations')->fetchColumn();
$totalBookings = (int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn();

$pageTitle = 'WanderIndia — Discover Incredible Destinations';
$activePage = 'home';
require_once __DIR__ . '/includes/header.php';
?>

<section class="hero-section d-flex align-items-center text-white">
  <div class="container py-5">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <span class="badge bg-warning text-dark mb-3 px-3 py-2 fw-semibold">Curated Travel Across India</span>
        <h1 class="display-4 fw-bold mb-3">Find Your Next Unforgettable Journey</h1>
        <p class="lead mb-4 text-light">Browse waterfalls, heritage forts, beaches, and Himalayan escapes—with instant trip booking and traveler reviews.</p>
        <form action="<?= e(base_url('destinations.php')) ?>" method="get" class="bg-white rounded-3 p-2 shadow-lg">
          <div class="row g-2 align-items-center">
            <div class="col-md-5">
              <input type="text" name="q" class="form-control border-0" placeholder="Search destination, city, or state...">
            </div>
            <div class="col-md-4">
              <select name="category" class="form-select border-0">
                <option value="">All Categories</option>
                <?php foreach (destination_categories() as $cat): ?>
                  <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-md-3 d-grid">
              <button type="submit" class="btn btn-primary fw-semibold">
                <i class="bi bi-search me-1"></i> Explore
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="container my-5">
  <div class="row g-3 text-center">
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h3 class="fw-bold text-primary mb-0"><?= $totalDestinations ?>+</h3>
        <p class="text-muted small mb-0">Handpicked Destinations</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h3 class="fw-bold text-primary mb-0"><?= $totalStates ?></h3>
        <p class="text-muted small mb-0">States &amp; Regions Covered</p>
      </div>
    </div>
    <div class="col-md-4">
      <div class="stat-card shadow-sm">
        <h3 class="fw-bold text-primary mb-0"><?= $totalBookings ?>+</h3>
        <p class="text-muted small mb-0">Trips Booked via Portal</p>
      </div>
    </div>
  </div>
</section>

<section class="container my-5">
  <div class="d-flex justify-content-between align-items-end mb-4 flex-wrap gap-2">
    <div>
      <p class="text-primary fw-semibold small text-uppercase mb-1">Top Picks</p>
      <h2 class="fw-bold mb-0">Featured Destinations</h2>
    </div>
    <a href="<?= e(base_url('destinations.php')) ?>" class="btn btn-outline-primary btn-sm">
      View All Destinations <i class="bi bi-arrow-right ms-1"></i>
    </a>
  </div>

  <div class="row g-4">
    <?php foreach ($featured as $item): ?>
      <div class="col-md-6 col-lg-4">
        <article class="destination-card h-100 d-flex flex-column">
          <div class="position-relative">
            <img src="<?= e($item['image_url']) ?>" alt="<?= e($item['title']) ?>" class="destination-img" loading="lazy">
            <span class="badge bg-dark bg-opacity-75 position-absolute top-0 start-0 m-3 category-pill"><?= e($item['category']) ?></span>
          </div>
          <div class="p-3 d-flex flex-column flex-grow-1">
            <div class="d-flex justify-content-between align-items-center small text-muted mb-1">
              <span><i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($item['location']) ?>, <?= e($item['state']) ?></span>
              <span><i class="bi bi-star-fill text-warning me-1"></i><?= $item['review_count'] > 0 ? e((string) $item['avg_rating']) : 'New' ?></span>
            </div>
            <h5 class="fw-bold mb-2"><?= e($item['title']) ?></h5>
            <p class="text-muted small flex-grow-1"><?= e($item['short_description']) ?></p>
            <div class="d-flex justify-content-between align-items-center pt-2 border-top mt-2">
              <div>
                <span class="fw-bold text-primary fs-5"><?= e(format_inr((float) $item['price_per_person'])) ?></span>
                <span class="text-muted small">/ <?= (int) $item['duration_days'] ?> days</span>
              </div>
              <a href="<?= e(base_url('destination.php?slug=' . urlencode($item['slug']))) ?>" class="btn btn-sm btn-primary">Details</a>
            </div>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
