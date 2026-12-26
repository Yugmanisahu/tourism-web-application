<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

$pdo = get_db();
$slug = trim((string) ($_GET['slug'] ?? ''));

$stmt = $pdo->prepare('SELECT * FROM destinations WHERE slug = :slug LIMIT 1');
$stmt->execute(['slug' => $slug]);
$destination = $stmt->fetch();

if (!$destination) {
    http_response_code(404);
    set_flash('danger', 'Destination not found.');
    redirect(base_url('destinations.php'));
}

$destId = (int) $destination['id'];
$user = current_user();

// Handle POST actions: booking, favorite toggle, or review submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    require_login();
    $action = (string) ($_POST['action'] ?? '');
    $userId = (int) $user['id'];

    if ($action === 'book') {
        $travelDate = trim((string) ($_POST['travel_date'] ?? ''));
        $travelers = max(1, min(20, (int) ($_POST['travelers'] ?? 1)));
        $notes = trim((string) ($_POST['notes'] ?? ''));

        $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $travelDate);
        $today = new DateTimeImmutable('today');
        if (!$parsedDate || $parsedDate < $today) {
            set_flash('danger', 'Please select a valid future travel date.');
        } else {
            $totalPrice = (float) $destination['price_per_person'] * $travelers;
            $ins = $pdo->prepare(
                'INSERT INTO bookings (user_id, destination_id, travel_date, travelers, total_price, notes)
                 VALUES (:uid, :did, :tdate, :travelers, :total, :notes)'
            );
            $ins->execute([
                'uid' => $userId,
                'did' => $destId,
                'tdate' => $parsedDate->format('Y-m-d'),
                'travelers' => $travelers,
                'total' => $totalPrice,
                'notes' => mb_substr($notes, 0, 500),
            ]);
            set_flash('success', 'Booking request submitted! View it anytime in My Trips.');
            redirect(base_url('dashboard.php'));
        }
    } elseif ($action === 'toggle_favorite') {
        $exists = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = :uid AND destination_id = :did');
        $exists->execute(['uid' => $userId, 'did' => $destId]);
        if ($exists->fetch()) {
            $del = $pdo->prepare('DELETE FROM favorites WHERE user_id = :uid AND destination_id = :did');
            $del->execute(['uid' => $userId, 'did' => $destId]);
            set_flash('info', 'Removed from your saved destinations.');
        } else {
            $add = $pdo->prepare('INSERT INTO favorites (user_id, destination_id) VALUES (:uid, :did)');
            $add->execute(['uid' => $userId, 'did' => $destId]);
            set_flash('success', 'Saved to your wishlist!');
        }
        redirect(base_url('destination.php?slug=' . urlencode($slug)));
    } elseif ($action === 'review') {
        $rating = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
        $comment = trim((string) ($_POST['comment'] ?? ''));
        if ($comment === '') {
            set_flash('danger', 'Please write a short comment with your rating.');
        } else {
            $up = $pdo->prepare(
                'INSERT INTO reviews (user_id, destination_id, rating, comment)
                 VALUES (:uid, :did, :rating, :comment)
                 ON DUPLICATE KEY UPDATE rating = VALUES(rating), comment = VALUES(comment)'
            );
            $up->execute([
                'uid' => $userId,
                'did' => $destId,
                'rating' => $rating,
                'comment' => $comment,
            ]);
            set_flash('success', 'Thank you for sharing your review!');
        }
        redirect(base_url('destination.php?slug=' . urlencode($slug)));
    }
}

$isFavorite = false;
if ($user) {
    $favStmt = $pdo->prepare('SELECT 1 FROM favorites WHERE user_id = :uid AND destination_id = :did');
    $favStmt->execute(['uid' => (int) $user['id'], 'did' => $destId]);
    $isFavorite = (bool) $favStmt->fetch();
}

$revStmt = $pdo->prepare(
    'SELECT r.*, u.full_name
     FROM reviews r
     JOIN users u ON u.id = r.user_id
     WHERE r.destination_id = :did
     ORDER BY r.created_at DESC'
);
$revStmt->execute(['did' => $destId]);
$reviews = $revStmt->fetchAll();

$avgRating = $reviews ? round(array_sum(array_column($reviews, 'rating')) / count($reviews), 1) : 0;
$highlights = array_filter(array_map('trim', explode('|', (string) ($destination['highlights'] ?? ''))));

$pageTitle = $destination['title'] . ' — WanderIndia';
$activePage = 'destinations';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container my-4">
  <nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small">
      <li class="breadcrumb-item"><a href="<?= e(base_url('index.php')) ?>">Home</a></li>
      <li class="breadcrumb-item"><a href="<?= e(base_url('destinations.php')) ?>">Destinations</a></li>
      <li class="breadcrumb-item active" aria-current="page"><?= e($destination['title']) ?></li>
    </ol>
  </nav>

  <div class="row g-4">
    <div class="col-lg-8">
      <img src="<?= e($destination['image_url']) ?>" alt="<?= e($destination['title']) ?>" class="detail-hero-img shadow-sm mb-4">

      <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
          <span class="badge bg-primary mb-2"><?= e($destination['category']) ?></span>
          <h1 class="fw-bold mb-1"><?= e($destination['title']) ?></h1>
          <p class="text-muted mb-0">
            <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($destination['location']) ?>, <?= e($destination['state']) ?>
            &nbsp;&bull;&nbsp;
            <i class="bi bi-clock me-1"></i><?= (int) $destination['duration_days'] ?> days
            &nbsp;&bull;&nbsp;
            <i class="bi bi-calendar3 me-1"></i>Best time: <?= e($destination['best_season']) ?>
          </p>
        </div>

        <?php if ($user): ?>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="toggle_favorite">
            <button type="submit" class="btn <?= $isFavorite ? 'btn-danger' : 'btn-outline-danger' ?> btn-sm">
              <i class="bi <?= $isFavorite ? 'bi-heart-fill' : 'bi-heart' ?> me-1"></i>
              <?= $isFavorite ? 'Saved' : 'Save Trip' ?>
            </button>
          </form>
        <?php endif; ?>
      </div>

      <div class="card border-0 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3">Overview</h4>
        <p class="mb-3"><?= nl2br(e($destination['description'])) ?></p>
        <?php if ($highlights): ?>
          <h6 class="fw-bold mb-2">Trip Highlights</h6>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($highlights as $hl): ?>
              <span class="badge bg-light text-dark border px-3 py-2"><i class="bi bi-check-circle-fill text-success me-1"></i><?= e($hl) ?></span>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="card border-0 shadow-sm p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h4 class="fw-bold mb-0">Traveler Reviews (<?= count($reviews) ?>)</h4>
          <?php if ($reviews): ?>
            <span class="badge bg-warning text-dark fs-6"><i class="bi bi-star-fill me-1"></i><?= e((string) $avgRating) ?> / 5</span>
          <?php endif; ?>
        </div>

        <?php if ($user): ?>
          <form method="post" class="bg-light rounded-3 p-3 mb-4">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="review">
            <div class="row g-2 align-items-end">
              <div class="col-md-3">
                <label class="form-label small fw-semibold" for="rating">Rating</label>
                <select id="rating" name="rating" class="form-select">
                  <?php for ($r = 5; $r >= 1; $r--): ?>
                    <option value="<?= $r ?>"><?= $r ?> Star<?= $r > 1 ? 's' : '' ?></option>
                  <?php endfor; ?>
                </select>
              </div>
              <div class="col-md-7">
                <label class="form-label small fw-semibold" for="comment">Your Review</label>
                <input id="comment" type="text" name="comment" class="form-control" placeholder="Share tips from your trip..." required>
              </div>
              <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Post</button>
              </div>
            </div>
          </form>
        <?php else: ?>
          <p class="text-muted small"><a href="<?= e(base_url('login.php')) ?>">Log in</a> to leave a review.</p>
        <?php endif; ?>

        <?php if (!$reviews): ?>
          <p class="text-muted mb-0">No reviews yet. Be the first traveler to share your experience!</p>
        <?php else: ?>
          <?php foreach ($reviews as $rev): ?>
            <div class="border-top py-3">
              <div class="d-flex justify-content-between align-items-center mb-1">
                <strong><?= e($rev['full_name']) ?></strong>
                <span class="text-warning small"><?= str_repeat('★', (int) $rev['rating']) . str_repeat('☆', 5 - (int) $rev['rating']) ?></span>
              </div>
              <p class="mb-1 small"><?= e($rev['comment']) ?></p>
              <span class="text-muted" style="font-size: 0.78rem;"><?= e(date('M j, Y', strtotime($rev['created_at']))) ?></span>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm p-4 booking-box">
        <p class="text-muted small mb-1">Starting from</p>
        <div class="d-flex align-items-baseline gap-2 mb-3">
          <span id="unit-price" data-price="<?= e((string) $destination['price_per_person']) ?>" class="fs-2 fw-bold text-primary">
            <?= e(format_inr((float) $destination['price_per_person'])) ?>
          </span>
          <span class="text-muted">/ person</span>
        </div>

        <?php if ($user): ?>
          <form method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="book">
            <div class="mb-3">
              <label for="travel_date" class="form-label small fw-semibold">Travel Date</label>
              <input id="travel_date" type="date" name="travel_date" class="form-control" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required>
            </div>
            <div class="mb-3">
              <label for="travelers-input" class="form-label small fw-semibold">Number of Travelers</label>
              <input id="travelers-input" type="number" name="travelers" class="form-control" value="1" min="1" max="20" required>
            </div>
            <div class="mb-3">
              <label for="notes" class="form-label small fw-semibold">Special Requests (Optional)</label>
              <textarea id="notes" name="notes" rows="2" class="form-control" maxlength="500" placeholder="Pickup preferences, room type..."></textarea>
            </div>
            <div class="d-flex justify-content-between align-items-center bg-light rounded-2 p-2 px-3 mb-3">
              <span class="small fw-semibold">Estimated Total</span>
              <span id="total-estimate" class="fw-bold text-dark fs-5"><?= e(format_inr((float) $destination['price_per_person'])) ?></span>
            </div>
            <button type="submit" class="btn btn-primary w-100 fw-semibold">Request Booking</button>
          </form>
        <?php else: ?>
          <p class="text-muted small">Create a free account or sign in to book this itinerary and save favorites.</p>
          <a href="<?= e(base_url('login.php')) ?>" class="btn btn-primary w-100 mb-2">Login to Book</a>
          <a href="<?= e(base_url('register.php')) ?>" class="btn btn-outline-secondary w-100">Create Account</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
