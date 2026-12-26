<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(base_url('dashboard.php'));
}

$error = '';
$fullName = '';
$email = '';
$phone = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $fullName = trim((string) ($_POST['full_name'] ?? ''));
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $phone = trim((string) ($_POST['phone'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['password_confirm'] ?? '');

    if ($fullName === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid full name and email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        $pdo = get_db();
        $check = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
        $check->execute(['email' => $email]);
        if ($check->fetch()) {
            $error = 'An account with this email already exists.';
        } else {
            $ins = $pdo->prepare(
                'INSERT INTO users (full_name, email, password_hash, phone, role)
                 VALUES (:name, :email, :hash, :phone, "user")'
            );
            $ins->execute([
                'name' => mb_substr($fullName, 0, 120),
                'email' => $email,
                'hash' => password_hash($password, PASSWORD_BCRYPT),
                'phone' => mb_substr($phone, 0, 25),
            ]);
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $pdo->lastInsertId(),
                'full_name' => $fullName,
                'email' => $email,
                'role' => 'user',
            ];
            set_flash('success', 'Account created! Start exploring destinations.');
            redirect(base_url('dashboard.php'));
        }
    }
}

$pageTitle = 'Create Account — WanderIndia';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card border-0 shadow-sm p-4">
        <h2 class="fw-bold text-center mb-1">Create Account</h2>
        <p class="text-muted text-center small mb-4">Join WanderIndia to plan and book curated trips.</p>

        <?php if ($error !== ''): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" id="register-form">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="full_name" class="form-label small fw-semibold">Full Name</label>
            <input id="full_name" type="text" name="full_name" value="<?= e($fullName) ?>" class="form-control" required maxlength="120">
          </div>
          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" type="email" name="email" value="<?= e($email) ?>" class="form-control" required>
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label small fw-semibold">Phone (Optional)</label>
            <input id="phone" type="tel" name="phone" value="<?= e($phone) ?>" class="form-control" maxlength="25">
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password (min 8 chars)</label>
            <input id="password" type="password" name="password" class="form-control" minlength="8" required>
          </div>
          <div class="mb-3">
            <label for="password_confirm" class="form-label small fw-semibold">Confirm Password</label>
            <input id="password_confirm" type="password" name="password_confirm" class="form-control" minlength="8" required>
            <div id="pw-match-feedback" class="text-danger small mt-1 d-none"></div>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Sign Up</button>
        </form>

        <p class="text-center small text-muted mt-3 mb-0">
          Already have an account? <a href="<?= e(base_url('login.php')) ?>">Login</a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
