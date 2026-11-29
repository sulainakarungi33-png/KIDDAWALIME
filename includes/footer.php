</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="logo-box mb-3" href="<?= url('index.php') ?>"><img src="<?= url('assets/img/logo.jpg') ?>" alt="Kidawalime Bakery"></a>
        <p><?= e(setting('footer_description')) ?></p>
        <div class="social">
          <?php foreach (['facebook' => 'facebook', 'instagram' => 'instagram', 'twitter' => 'twitter-x', 'whatsapp' => 'whatsapp'] as $k => $icon): ?>
            <a href="<?= e(setting($k . '_url', '#')) ?>" target="_blank" rel="noopener" aria-label="<?= e(ucfirst($k)) ?>"><i class="bi bi-<?= $icon ?>"></i></a>
          <?php endforeach; ?>
        </div>
      </div>
      <div class="col-6 col-lg-3 offset-lg-1">
        <h5>Quick Links</h5>
        <ul class="list-unstyled">
          <li><a href="<?= url('index.php') ?>">Home</a></li>
          <li><a href="<?= url('about.php') ?>">About Us</a></li>
          <li><a href="<?= url('products.php') ?>">Products</a></li>
          <li><a href="<?= url('order.php') ?>">Place an Order</a></li>
          <li><a href="<?= url('blog.php') ?>">Blog</a></li>
          <li><a href="<?= url('contact.php') ?>">Contact Us</a></li>
          <li><a href="<?= url('login.php') ?>">Staff Login</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-4">
        <h5>Contact</h5>
        <p class="mb-1"><?= e(setting('phone')) ?></p>
        <p class="mb-1"><?= e(setting('email')) ?></p>
        <p class="mb-1"><?= e(setting('address')) ?></p>
      </div>
    </div>
  </div>
  <div class="footer-bottom text-center">
    &copy; <?= date('Y') ?> <?= e(setting('copyright_text', 'Kidawalime Bakery. All rights reserved.')) ?>
  </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
