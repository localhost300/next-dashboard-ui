<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['admin', 'super_admin']);

$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $logoPath = handle_upload('logo') ?? get_setting('logo_path', '');
    set_setting('site_name', trim($_POST['site_name'] ?? 'GreenLife Hospital'));
    set_setting('primary_color', trim($_POST['primary_color'] ?? '#1a7f4d'));
    set_setting('hero_title', trim($_POST['hero_title'] ?? 'Compassionate Care'));
    set_setting('hero_subtitle', trim($_POST['hero_subtitle'] ?? 'Modern healing in a calming environment.'));
    set_setting('hero_cta', trim($_POST['hero_cta'] ?? 'Book an Appointment'));
    set_setting('hero_cta_link', trim($_POST['hero_cta_link'] ?? '#contact'));
    set_setting('contact_email', trim($_POST['contact_email'] ?? 'info@example.com'));
    set_setting('contact_phone', trim($_POST['contact_phone'] ?? ''));
    set_setting('contact_address', trim($_POST['contact_address'] ?? ''));
    if ($logoPath) {
        set_setting('logo_path', $logoPath);
    }

    redirect('/admin/settings.php?view=settings');
}

$settings = [
    'site_name' => get_setting('site_name', 'GreenLife Hospital'),
    'primary_color' => get_setting('primary_color', '#1a7f4d'),
    'hero_title' => get_setting('hero_title', 'Compassionate Care'),
    'hero_subtitle' => get_setting('hero_subtitle', 'Modern healing in a calming environment.'),
    'hero_cta' => get_setting('hero_cta', 'Book an Appointment'),
    'hero_cta_link' => get_setting('hero_cta_link', '#contact'),
    'contact_email' => get_setting('contact_email', 'info@example.com'),
    'contact_phone' => get_setting('contact_phone', ''),
    'contact_address' => get_setting('contact_address', ''),
    'logo_path' => get_setting('logo_path', ''),
];

include __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3">Site Settings</h1>
    <p class="text-muted">Update branding, hero content, and contact information.</p>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form method="post" enctype="multipart/form-data" class="row g-4">
            <div class="col-md-6">
                <h2 class="h5 text-success mb-3">Branding</h2>
                <div class="mb-3">
                    <label class="form-label">Site Name</label>
                    <input type="text" name="site_name" class="form-control" value="<?= e($settings['site_name']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Primary Color</label>
                    <input type="color" name="primary_color" class="form-control form-control-color" value="<?= e($settings['primary_color']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Logo</label>
                    <?php if ($settings['logo_path']): ?>
                        <div class="mb-2">
                            <img src="<?= e($settings['logo_path']); ?>" alt="Logo" style="max-height: 80px;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="logo" class="form-control">
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="h5 text-success mb-3">Hero Section</h2>
                <div class="mb-3">
                    <label class="form-label">Headline</label>
                    <input type="text" name="hero_title" class="form-control" value="<?= e($settings['hero_title']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Subheadline</label>
                    <textarea name="hero_subtitle" class="form-control" rows="3"><?= e($settings['hero_subtitle']); ?></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label">CTA Text</label>
                    <input type="text" name="hero_cta" class="form-control" value="<?= e($settings['hero_cta']); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">CTA Link</label>
                    <input type="text" name="hero_cta_link" class="form-control" value="<?= e($settings['hero_cta_link']); ?>">
                </div>
            </div>
            <div class="col-12">
                <h2 class="h5 text-success mb-3">Contact Information</h2>
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="email" name="contact_email" class="form-control" value="<?= e($settings['contact_email']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Phone</label>
                <input type="text" name="contact_phone" class="form-control" value="<?= e($settings['contact_phone']); ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Address</label>
                <input type="text" name="contact_address" class="form-control" value="<?= e($settings['contact_address']); ?>">
            </div>
            <div class="col-12">
                <button type="submit" class="btn btn-success mt-3">Update Settings</button>
            </div>
        </form>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
