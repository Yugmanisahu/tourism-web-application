<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_login();

$pdo = get_db();
$user = current_user();
$userId = (int) $user['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'cancel_booking') {
        $bookingId = (int) ($_POST['booking_id'] ?? 0);
        $stmt = $pdo->prepare('UPDATE bookings SET status = "cancelled" WHERE id = :bid AND user_id = :uid AND status != "cancelled"');
        $stmt->execute(['bid' => $bookingId, 'uid' => $userId]);
        set_flash('info', 'Booking cancelled.');
        redirect(base_url('dashboard.php'));
    }

    if ($action === 'update_profile') {
        $newName = trim((string) ($_POST['full_name'] ?? ''));
        $newPhone = trim((string) ($_POST['phone'] ?? ''));
        if ($newName !== '') {
            $upd = $pdo->prepare('UPDATE users SET full_name = :name, phone = :phone WHERE id = :uid');
            $upd->execute([
                'name' => mb_substr($newName, 0, 120),
                'phone' => mb_substr($newPhone, 0, 25),
                'uid' => $userId,
            ]);
            $_SESSION['user']['full_name'] = $newName;
            set_flash('success', 'Profile updated.');
        }
        redirect(base_url('dashboard.php'));
    }
}

$profileStmt = $pdo->prepare('SELECT full_name, email, phone, role, created_at FROM users WHERE id = :uid');
$profileStmt->execute(['uid' => $userId]);
$profile = $profileStmt->fetch();

$bookingsStmt = $pdo->prepare(
    'SELECT b.*, d.title, d.slug, d.location, d.state
     FROM bookings b
     JOIN destinations d ON d.id = b.destination_id
     WHERE b.user_id = :uid
     ORDER BY b.created_at DESC'
);
$bookingsStmt->execute(['uid' => $userId]);
$bookings = $bookingsStmt->fetchAll();

$favStmt = $pdo->prepare(
    'SELECT d.*
     FROM favorites f
     JOIN destinations d ON d.id = f.destination_id
     WHERE f.user_id = :uid
     ORDER BY f.created_at DESC'
);
$favStmt->execute(['uid' => $userId]);
$favorites = $favStmt->fetchAll();

$pageTitle = 'My Trips — WanderIndia';
$activePage = 'dashboard';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
    <div>
      <h1 class="fw-bold mb-1">Welcome, <?= e($profile['full_name']) ?></h1>
      <p class="text-muted mb-0">Manage your bookings, saved destinations, and profile details.</p>
    </div>
    <a href="<?= e(base_url('destinations.php')) ?>" class="btn btn-primary btn-sm">Plan Another Trip</a>
  </div>

  <div class="row g-4">
    <div class="col-lg-8">
      <div class="card border-0 shadow-sm p-4 mb-4">
        <h4 class="fw-bold mb-3">My Bookings (<?= count($bookings) ?>)</h4>
        <?php if (!$bookings): ?>
          <p class="text-muted mb-0">You haven't booked a trip yet. Browse our <a href="<?= e(base_url('destinations.php')) ?>">destinations</a> to get started.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>Destination</th>
                  <th>Date</th>
                  <th>Travelers</th>
                  <th>Total</th>
                  <th>Status</th>
                  <th></th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($bookings as $b): ?>
                  <?php
                    $badgeClass = match ($b['status']) {
                        'confirmed' => 'success',
                        'cancelled' => 'secondary',
                        default => 'warning text-dark',
                    };
                  ?>
                  <tr>
                    <td>
                      <a href="<?= e(base_url('destination.php?slug=' . urlencode($b['slug']))) ?>" class="fw-semibold text-decoration-none"><?= e($b['title']) ?></a>
                      <div class="small text-muted"><?= e($b['location']) ?>, <?= e($b['state']) ?></div>
                    </td>
                    <td class="small"><?= e(date('M j, Y', strtotime($b['travel_date']))) ?></td>
                    <td><?= (int) $b['travelers'] ?></td>
                    <td class="fw-semibold"><?= e(format_inr((float) $b['total_price'])) ?></td>
                    <td><span class="badge bg-<?= $badgeClass ?> text-capitalize"><?= e($b['status']) ?></span></td>
                    <td class="text-end">
                      <?php if ($b['status'] !== 'cancelled'): ?>
                        <form method="post" class="d-inline" onsubmit="return confirm('Cancel this booking?');">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="cancel_booking">
                          <input type="hidden" name="booking_id" value="<?= (int) $b['id'] ?>">
                          <button type="submit" class="btn btn-outline-danger btn-sm">Cancel</button>
                        </form>
                      <?php endif; ?>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>

      <div class="card border-0 shadow-sm p-4">
        <h4 class="fw-bold mb-3">Saved Destinations (<?= count($favorites) ?>)</h4>
        <?php if (!$favorites): ?>
          <p class="text-muted mb-0">No saved trips yet. Click "Save Trip" on any destination page.</p>
        <?php else: ?>
          <div class="row g-3">
            <?php foreach ($favorites as $f): ?>
              <div class="col-md-6">
                <div class="border rounded-3 p-3 h-100 d-flex justify-content-between align-items-center">
                  <div>
                    <a href="<?= e(base_url('destination.php?slug=' . urlencode($f['slug']))) ?>" class="fw-semibold text-decoration-none"><?= e($f['title']) ?></a>
                    <div class="small text-muted"><?= e($f['location']) ?> &bull; <?= e(format_inr((float) $f['price_per_person'])) ?></div>
                  </div>
                  <i class="bi bi-heart-fill text-danger"></i>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-4">
      <div class="card border-0 shadow-sm p-4">
        <h5 class="fw-bold mb-3">Account Details</h5>
        <form method="post">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="update_profile">
          <div class="mb-3">
            <label for="profile_name" class="form-label small fw-semibold">Full Name</label>
            <input id="profile_name" type="text" name="full_name" value="<?= e($profile['full_name']) ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Email</label>
            <input type="email" value="<?= e($profile['email']) ?>" class="form-control" disabled>
          </div>
          <div class="mb-3">
            <label for="profile_phone" class="form-label small fw-semibold">Phone</label>
            <input id="profile_phone" type="tel" name="phone" value="<?= e((string) ($profile['phone'] ?? '')) ?>" class="form-control">
          </div>
          <button type="submit" class="btn btn-outline-primary w-100">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
