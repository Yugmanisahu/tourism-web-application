  </main>

  <footer class="bg-navy text-light py-4 mt-5">
    <div class="container">
      <div class="row align-items-center gy-3">
        <div class="col-md-6">
          <h6 class="fw-bold mb-1"><i class="bi bi-compass-fill text-warning me-2"></i>WanderIndia Tourism Portal</h6>
          <p class="small text-secondary mb-0">Full-stack destination discovery, booking, and user management built with HTML5, CSS3, Bootstrap 5, JavaScript, PHP &amp; MySQL.</p>
        </div>
        <div class="col-md-6 text-md-end small text-secondary">
          <a href="<?= e(base_url('destinations.php')) ?>" class="text-light text-decoration-none me-3">Explore</a>
          <a href="<?= e(base_url('api/destinations.php')) ?>" class="text-light text-decoration-none me-3">JSON API</a>
          <span>&copy; <?= date('Y') ?> Yugmani Sahu</span>
        </div>
      </div>
    </div>
  </footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="<?= e(base_url('assets/js/main.js')) ?>"></script>
</body>
</html>
