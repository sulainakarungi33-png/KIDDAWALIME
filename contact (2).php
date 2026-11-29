<?php
require_once __DIR__ . '/includes/functions.php';
$errors = [];
$old = ['name' => '', 'email' => '', 'phone' => '', 'subject' => (string)($_GET['subject'] ?? ''), 'message' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = ['name' => post('name'), 'email' => post('email'), 'phone' => post('phone'), 'subject' => post('subject'), 'message' => post('message')];
    // Honeypot: real users leave this empty
    if (post('website') !== '') { redirect('contact.php'); }

    if ($old['name'] === '' || mb_strlen($old['name']) > 120) $errors[] = 'Please enter your name (max 120 characters).';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 150) $errors[] = 'Please enter a valid email address.';
    if ($old['phone'] !== '' && !preg_match('/^[0-9+()\-\s]{6,30}$/', $old['phone'])) $errors[] = 'Telephone number may only contain digits, spaces, + ( ) and -.';
    if ($old['subject'] === '' || mb_strlen($old['subject']) > 200) $errors[] = 'Please enter a subject (max 200 characters).';
    if (mb_strlen($old['message']) < 10 || mb_strlen($old['message']) > 5000) $errors[] = 'Your message must be between 10 and 5000 characters.';

    if (!$errors) {
        db()->prepare('INSERT INTO enquiries (customer_name, email, phone, subject, message) VALUES (?,?,?,?,?)')
            ->execute([$old['name'], $old['email'], $old['phone'] ?: null, $old['subject'], $old['message']]);
        flash('success', 'Thank you! Your enquiry has been sent. We will get back to you soon.');
        redirect('contact.php');
    }
}

$page = 'contact';
$pageTitle = 'Contact Us';
$pageDesc = 'Contact Kidawalime Bakery for cake orders, bread and bakery enquiries. Send us a message or find our phone, email and location.';
require __DIR__ . '/includes/header.php';
// Bakery location (Kadoma Lane, Kyamasongi, Kabarole). Used unless a map URL is set in the dashboard.
$map = setting('map_embed_url') ?: 'https://www.google.com/maps?q=0.6584976,30.3296303&z=17&output=embed';
?>
<div class="page-banner"><div class="container"><h1>Contact Us</h1></div></div>
<section class="section">
  <div class="container">
    <?= flash_render() ?>
    <div class="row g-5">
      <div class="col-lg-5">
        <h3>Get in Touch</h3>
        <div class="info-box"><div><strong>Phone</strong><br><?= e(setting('phone')) ?></div></div>
        <div class="info-box"><div><strong>Email</strong><br><?= e(setting('email')) ?></div></div>
        <div class="info-box"><div><strong>Location</strong><br><?= e(setting('address')) ?></div></div>
        <div class="info-box"><div><strong>Opening hours</strong><br><?= e(setting('opening_hours')) ?></div></div>
        <div class="social site-footer bg-transparent border-0 p-0 mb-4">
          <?php foreach (['facebook' => 'facebook', 'instagram' => 'instagram', 'twitter' => 'twitter-x', 'whatsapp' => 'whatsapp'] as $k => $icon): ?>
            <a href="<?= e(setting($k . '_url', '#')) ?>" target="_blank" rel="noopener" class="text-white" aria-label="<?= e(ucfirst($k)) ?>"><i class="bi bi-<?= $icon ?>"></i></a>
          <?php endforeach; ?>
        </div>
        <div class="map-wrap">
          <?php if ($map): ?>
            <iframe src="<?= e($map) ?>" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Kidawalime Bakery location"></iframe>
          <?php else: ?>
            <div class="map-placeholder"><div><i class="bi bi-map fs-1 text-green"></i><p class="mb-0 mt-2">Google Maps location will appear here once the bakery's verified location is added in the dashboard.</p></div></div>
          <?php endif; ?>
        </div>
      </div>
      <div class="col-lg-7">
        <h3>Send Us an Enquiry</h3>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" novalidate>
          <?= csrf_field() ?>
          <div style="position:absolute;left:-9999px" aria-hidden="true"><input type="text" name="website" tabindex="-1" autocomplete="off"></div>
          <div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="name">Name *</label><input class="form-control" id="name" name="name" required maxlength="120" value="<?= e($old['name']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="email">Email *</label><input type="email" class="form-control" id="email" name="email" required maxlength="150" value="<?= e($old['email']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="phone">Telephone</label><input type="tel" class="form-control" id="phone" name="phone" maxlength="30" value="<?= e($old['phone']) ?>"></div>
            <div class="col-md-6"><label class="form-label" for="subject">Subject *</label><input class="form-control" id="subject" name="subject" required maxlength="200" value="<?= e($old['subject']) ?>"></div>
            <div class="col-12"><label class="form-label" for="message">Message *</label><textarea class="form-control" id="message" name="message" rows="6" required maxlength="5000"><?= e($old['message']) ?></textarea></div>
            <div class="col-12"><button class="btn btn-maroon btn-lg rounded-pill px-5">Submit</button></div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
