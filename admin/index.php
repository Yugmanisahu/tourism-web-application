<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/auth.php';
require_admin();

$pdo = get_db();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'update_booking_status') {
        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'pending');
        if (in_array($status, ['pending', 'confirmed', 'cancelled'], true)) {
            $stmt = $pdo->prepare('UPDATE bookings SET status = :status WHERE id = :id');
            $stmt->execute(['status' => $status, 'id' => $bookingId]);
            set_flash('success', 'Booking status updated.');
        }
        redirect(base_url('admin/index.php'));
    }

    if ($action === 'add_destination') {
        $title = trim((string) ($_POST['title'] ?? ''));
        $location = trim((string) ($_POST['location'] ?? ''));
        $state = trim((string) ($_POST['state'] ?? ''));
        $category = (string) ($_POST['category'] ?? 'Nature');
        $price = max(0, (float) ($_POST['price_per_person'] ?? 0));
        $days = max(1, (int) ($_POST['duration_days'] ?? 3));
        $season = trim((string) ($_POST['best_season'] ?? 'Oct - Mar'));
        $imageUrl = trim((string) ($_POST['image_url'] ?? ''));
        $shortDesc = trim((string) ($_POST['short_description'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $highlights = trim((string) ($_POST['highlights'] ?? ''));
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        if ($title === '' || $location === '' || !in_array($category, destination_categories(), true)) {
            set_flash('danger', 'Please complete required destination fields.');
        } else {
            $slug = slugify($title) . '-' . substr(bin2hex(random_bytes(2)), 0, 4);
            $stmt = $pdo->prepare(
                'INSERT INTO destinations
                 (title, slug, location, state, category, price_per_person, duration_days, best_season, image_url, short_description, description, highlights, is_featured)
                 VALUES
                 (:title, :slug, :location, :state, :category, :price, :days, :season, :image_url, :short_desc, :description, :highlights, :featured)'
            );
            $stmt->execute([
                'title' => $title,
                'slug' => $slug,
                'location' => $location,
                'state' => $state,
                'category' => $category,
                'price' => $price,
                'days' => $days,
                'season' => $season,
                'image_url' => filter_var($imageUrl, FILTER_VALIDATE_URL) ? $imageUrl : 'https://images.unsplash.com/photo-1524492412937-b28074a5d7da?auto=format&fit=crop&w=1200&q=80',
                'short_desc' => mb_substr($shortDesc, 0, 280),
                'description' => $description !== '' ? $description : $shortDesc,
                'highlights' => mb_substr($highlights, 0, 500),
                'featured' => $isFeatured,
            ]);
            set_flash('success', 'Destination added to catalog.');
        }
        redirect(base_url('admin/index.php'));
    }

    if ($action === 'delete_destination') {
        $destId = (int) ($_POST['destination_id'] ?? 0);
        $del = $pdo->prepare('DELETE FROM destinations WHERE id = :id');
        $del->execute(['id' => $destId]);
        set_flash('info', 'Destination deleted.');
        redirect(base_url('admin/index.php'));
    }
}

$stats = [
    'users' => (int) $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
    'destinations' => (int) $pdo->query('SELECT COUNT(*) FROM destinations')->fetchColumn(),
    'bookings' => (int) $pdo->query('SELECT COUNT(*) FROM bookings')->fetchColumn(),
    'revenue' => (float) $pdo->query('SELECT COALESCE(SUM(total_price), 0) FROM bookings WHERE status = "confirmed"')->fetchColumn(),
];

$allBookings = $pdo->query(
    'SELECT b.*, u.full_name, u.email, d.title AS destination_title
     FROM bookings b
     JOIN users u ON u.id = b.user_id
     JOIN destinations d ON d.id = b.destination_id
     ORDER BY b.created_at DESC
     LIMIT 30'
)->fetchAll();

$allDestinations = $pdo->query('SELECT id, title, slug, state, category, price_per_person, is_featured FROM destinations ORDER BY id DESC')->fetchAll();

$pageTitle = 'Admin Panel — WanderIndia';
$activePage = 'admin';
require_once __DIR__ . '/../includes/header.php';
?>

<section class="container my-5">
  <h1 class="fw-bold mb-1">Admin Management Console</h1>
  <p class="text-muted mb-4">Manage destination listings, bookings, and platform metrics.</p>

  <div class="row g-3 mb-4">
    <div class="col-6 col-lg-3"><div class="stat-card"><small class="text-muted">Users</small><h3 class="fw-bold mb-0"><?= $stats['users'] ?></h3></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><small class="text-muted">Destinations</small><h3 class="fw-bold mb-0"><?= $stats['destinations'] ?></h3></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><small class="text-muted">Bookings</small><h3 class="fw-bold mb-0"><?= $stats['bookings'] ?></h3></div></div>
    <div class="col-6 col-lg-3"><div class="stat-card"><small class="text-muted">Confirmed Revenue</small><h3 class="fw-bold text-success mb-0"><?= e(format_inr($stats['revenue'])) ?></h3></div></div>
  </div>

  <div class="card border-0 shadow-sm p-4 mb-4">
    <h4 class="fw-bold mb-3">Recent Bookings</h4>
    <?php if (!$allBookings): ?>
      <p class="text-muted mb-0">No bookings recorded yet.</p>
    <?php else: ?>
      <div class="table-responsive">
        <table class="table align-middle mb-0">
          <thead class="table-light">
            <tr><th>Traveler</th><th>Destination</th><th>Date</th><th>Total</th><th>Status</th></tr>
          </thead>
          <tbody>
            <?php foreach ($allBookings as $b): ?>
              <tr>
                <td><div class="fw-semibold"><?= e($b['full_name']) ?></div><small class="text-muted"><?= e($b['email']) ?></small></td>
                <td><?= e($b['destination_title']) ?> (<?= (int) $b['travelers'] ?>)</td>
                <td class="small"><?= e($b['travel_date']) ?></td>
                <td class="fw-semibold"><?= e(format_inr((float) $b['total_price'])) ?></td>
                <td>
                  <form method="post" class="d-flex gap-1">
                    <?= csrf_field() ?>
                    <input type="hidden" name="action" value="update_booking_status">
                    <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                    <select name="status" class="form-select form-select-sm" style="width: auto;">
                      <?php foreach (['pending', 'confirmed', 'cancelled'] as $st): ?>
                        <option value="<?= $st ?>" <?= $b['status'] === $st ? 'selected' : '' ?>><?= ucfirst($st) ?></option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="btn btn-sm btn-outline-primary">Save</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <div class="row g-4">
    <div class="col-lg-5">
      <div class="card border-0 shadow-sm p-4">
        <h4 class="fw-bold mb-3">Add New Destination</h4>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="add_destination">
          <div class="mb-2"><input type="text" name="title" class="form-control form-control-sm" placeholder="Destination Title" required></div>
          <div class="row g-2 mb-2">
            <div class="col-6"><input type="text" name="location" class="form-control form-control-sm" placeholder="City / Region" required></div>
            <div class="col-6"><input type="text" name="state" class="form-control form-control-sm" placeholder="State" required></div>
          </div>
          <div class="row g-2 mb-2">
            <div class="col-4">
              <select name="category" class="form-select form-select-sm">
                <?php foreach (destination_categories() as $cat): ?>
                  <option value="<?= e($cat) ?>"><?= e($cat) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="col-4"><input type="number" name="price_per_person" class="form-control form-control-sm" placeholder="Price (₹)" min="500" required></div>
            <div class="col-4"><input type="number" name="duration_days" class="form-control form-control-sm" placeholder="Days" value="3" min="1" required></div>
          </div>
          <div class="mb-2"><input type="text" name="best_season" class="form-control form-control-sm" placeholder="Best Season (e.g., Oct - Mar)" required></div>
          <div class="mb-2"><input type="url" name="image_url" class="form-control form-control-sm" placeholder="Cover Image URL"></div>
          <div class="mb-2"><input type="text" name="short_description" class="form-control form-control-sm" placeholder="Short summary (max 280 chars)" maxlength="280" required></div>
          <div class="mb-2"><textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Full description"></textarea></div>
          <div class="mb-2"><input type="text" name="highlights" class="form-control form-control-sm" placeholder="Highlights separated by |"></div>
          <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured">
            <label class="form-check-label small" for="is_featured">Feature on homepage</label>
          </div>
          <button type="submit" class="btn btn-primary btn-sm w-100">Add Destination</button>
        </form>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="card border-0 shadow-sm p-4">
        <h4 class="fw-bold mb-3">Manage Catalog (<?= count($allDestinations) ?>)</h4>
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead class="table-light">
              <tr><th>Title</th><th>State</th><th>Category</th><th>Price</th><th></th></tr>
            </thead>
            <tbody>
              <?php foreach ($allDestinations as $d): ?>
                <tr>
                  <td class="fw-semibold">
                    <?= e($d['title']) ?>
                    <?php if ($d['is_featured']): ?><span class="badge bg-warning text-dark ms-1">Featured</span><?php endif; ?>
                  </td>
                  <td class="small"><?= e($d['state']) ?></td>
                  <td class="small"><?= e($d['category']) ?></td>
                  <td class="small"><?= e(format_inr((float) $d['price_per_person'])) ?></td>
                  <td class="text-end">
                    <form method="post" onsubmit="return confirm('Delete this destination?');">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete_destination">
                      <input type="hidden" name="destination_id" value="<?= (int) $d['id'] ?>">
                      <button type="submit" class="btn btn-outline-danger btn-sm">Delete</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
