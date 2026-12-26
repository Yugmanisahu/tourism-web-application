<?php
declare(strict_types=1);

$pageTitle = $pageTitle ?? (app_config()['app_name'] ?? 'WanderIndia Tourism');
$activePage = $activePage ?? '';
$flash = get_flash();
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(base_url('assets/css/style.css')) ?>">
</head>
<body class="d-flex flex-column min-vh-100">
  <nav class="navbar navbar-expand-lg navbar-dark bg-navy sticky-top shadow-sm">
    <div class="container">
      <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="<?= e(base_url('index.php')) ?>">
        <i class="bi bi-compass-fill text-warning"></i>
        <span>WanderIndia</span>
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="mainNav">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= e(base_url('index.php')) ?>">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activePage === 'destinations' ? 'active' : '' ?>" href="<?= e(base_url('destinations.php')) ?>">Destinations</a>
          </li>
          <?php if ($user): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="<?= e(base_url('dashboard.php')) ?>">My Trips</a>
            </li>
          <?php endif; ?>
          <?php if (is_admin()): ?>
            <li class="nav-item">
              <a class="nav-link <?= $activePage === 'admin' ? 'active' : '' ?>" href="<?= e(base_url('admin/index.php')) ?>">Admin Panel</a>
            </li>
          <?php endif; ?>
        </ul>
        <div class="d-flex align-items-center gap-2">
          <?php if ($user): ?>
            <span class="text-light small me-2 d-none d-lg-inline">Hi, <?= e($user['full_name']) ?></span>
            <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('logout.php')) ?>">Logout</a>
          <?php else: ?>
            <a class="btn btn-outline-light btn-sm" href="<?= e(base_url('login.php')) ?>">Login</a>
            <a class="btn btn-warning btn-sm fw-semibold" href="<?= e(base_url('register.php')) ?>">Sign Up</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <?php if ($flash): ?>
    <div class="container mt-3">
      <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show shadow-sm" role="alert">
        <?= e($flash['message']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    </div>
  <?php endif; ?>

  <main class="flex-grow-1">
