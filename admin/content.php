<?php
$adminOnly = true; $adminPage = 'content'; $adminTitle = 'Manage Website Content';
require __DIR__ . '/_top.php';

$settingFields = [
    'phone' => 'Business phone', 'email' => 'Email address', 'address' => 'Physical location', 'opening_hours' => 'Opening hours',
    'map_embed_url' => 'Google Maps embed URL (src from Google Maps → Share → Embed a map)',
    'facebook_url' => 'Facebook URL', 'instagram_url' => 'Instagram URL', 'twitter_url' => 'X / Twitter URL', 'whatsapp_url' => 'WhatsApp link',
    'footer_description' => 'Footer description', 'copyright_text' => 'Copyright text (year is added automatically)',
];
$sections = [
    'home_welcome' => 'Homepage welcome message', 'home_cta' => 'Homepage call to action', 'about_intro' => 'About: company introduction',
    'about_history' => 'About: company history', 'about_mission' => 'About: mission', 'about_vision' => 'About: vision',
    'about_values' => 'About: core values (separate each with |)', 'about_services' => 'About: products and services',
    'about_why' => 'Why choose us (separate each point with |)',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['form'] ?? '') === 'settings') {
        $err = false;
        foreach ($settingFields as $k => $_) {
            $v = post($k);
            if ($k === 'map_embed_url' && $v !== '' && !preg_match('~^https://www\.google\.com/maps/embed\?[^\s"<>]+$~', $v)) {
                flash('danger', 'Map URL must be the src link starting with https://www.google.com/maps/embed?… (not the whole iframe).'); $err = true; continue;
            }
            if (preg_match('/_url$/', $k) && !in_array($k, ['map_embed_url'], true) && $v !== '' && $v !== '#' && !preg_match('~^https?://~i', $v)) {
                flash('danger', "$settingFields[$k] must start with http:// or https://"); $err = true; continue;
            }
            db()->prepare('INSERT INTO site_settings (setting_name, setting_value) VALUES (?,?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)')->execute([$k, $v]);
        }
        if (!$err) flash('success', 'Contact and footer information saved.');
    } elseif (isset($sections[$_POST['section'] ?? ''])) {
        $sec = $_POST['section'];
        $title = post('title'); $body = post('content');
        [$img, $imgErr] = upload_image($_FILES['image'] ?? [], 'content');
        if ($title === '' || $body === '') { flash('danger', 'Title and content are required.'); }
        elseif ($imgErr) { flash('danger', $imgErr); }
        else {
            $old = content($sec)['image'] ?? null;
            db()->prepare('INSERT INTO website_content (section_name, title, content, image) VALUES (?,?,?,?)
                           ON DUPLICATE KEY UPDATE title=VALUES(title), content=VALUES(content), image=COALESCE(VALUES(image), image)')
                ->execute([$sec, $title, $body, $img]);
            if ($img) delete_image($old, 'content');
            flash('success', 'Section saved.');
        }
    }
    redirect('admin/content.php');
}
?>
<div class="accordion mb-4" id="acc">
<?php $i = 0; foreach ($sections as $key => $label): $c = content($key); $i++; ?>
  <div class="accordion-item">
    <h2 class="accordion-header"><button class="accordion-button <?= $i > 1 ? 'collapsed' : '' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#s<?= $i ?>"><?= e($label) ?></button></h2>
    <div id="s<?= $i ?>" class="accordion-collapse collapse <?= $i === 1 ? 'show' : '' ?>" data-bs-parent="#acc"><div class="accordion-body">
      <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="section" value="<?= e($key) ?>">
        <div class="row g-3">
          <div class="col-md-8">
            <div class="mb-2"><label class="form-label">Title</label><input class="form-control" name="title" maxlength="200" required value="<?= e($c['title']) ?>"></div>
            <div><label class="form-label">Content</label><textarea class="form-control" rows="5" name="content" required><?= e($c['content']) ?></textarea></div>
          </div>
          <?php if (in_array($key, ['home_welcome', 'about_intro', 'about_history', 'about_mission', 'about_vision', 'about_services'], true)): ?>
          <div class="col-md-4"><label class="form-label">Image</label><img id="pv<?= $i ?>" class="img-fluid rounded mb-2" style="max-height:130px" src="<?= e(img_url($c['image'] ?? null, 'content')) ?>" alt="">
            <input type="file" class="form-control" name="image" accept="image/jpeg,image/png,image/webp,image/gif" data-preview="#pv<?= $i ?>"></div>
          <?php endif; ?>
        </div>
        <button class="btn btn-maroon mt-3">Save</button>
      </form>
    </div></div>
  </div>
<?php endforeach; ?>
</div>

<div class="card border-0 shadow-sm"><div class="card-body">
  <h2 class="h5">Contact information, social links and footer</h2>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="form" value="settings">
    <div class="row g-3">
      <?php foreach ($settingFields as $k => $label): ?>
        <div class="col-md-6"><label class="form-label"><?= e($label) ?></label><input class="form-control" name="<?= e($k) ?>" value="<?= e(settings()[$k] ?? '') ?>"></div>
      <?php endforeach; ?>
    </div>
    <button class="btn btn-maroon mt-3">Save contact &amp; footer</button>
  </form>
</div></div>
<?php require __DIR__ . '/_bottom.php'; ?>
