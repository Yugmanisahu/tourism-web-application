<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(base_url('dashboard.php'));
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $email = strtolower(trim((string) ($_POST['email'] ?? '')));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter both email and password.';
    } else {
        $stmt = get_db()->prepare('SELECT id, full_name, email, password_hash, role FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int) $user['id'],
                'full_name' => $user['full_name'],
                'email' => $user['email'],
                'role' => $user['role'],
            ];
            set_flash('success', 'Welcome back, ' . $user['full_name'] . '!');
            redirect(base_url($user['role'] === 'admin' ? 'admin/index.php' : 'dashboard.php'));
        }
        $error = 'Invalid email or password.';
    }
}

$pageTitle = 'Login — WanderIndia';
require_once __DIR__ . '/includes/header.php';
?>

<section class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card border-0 shadow-sm p-4">
        <h2 class="fw-bold text-center mb-1">Welcome Back</h2>
        <p class="text-muted text-center small mb-4">Sign in to manage bookings, reviews, and saved destinations.</p>

        <?php if ($error !== ''): ?>
          <div class="alert alert-danger py-2 small"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label for="email" class="form-label small fw-semibold">Email Address</label>
            <input id="email" type="email" name="email" value="<?= e($email) ?>" class="form-control" required autofocus>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label small fw-semibold">Password</label>
            <input id="password" type="password" name="password" class="form-control" required>
          </div>
          <button type="submit" class="btn btn-primary w-100 fw-semibold">Login</button>
        </form>

        <p class="text-center small text-muted mt-3 mb-0">
          Don't have an account? <a href="<?= e(base_url('register.php')) ?>">Create one</a>
        </p>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
