<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['admin', 'super_admin']);

$pdo = get_db_connection();

$slugs = ['about', 'contact'];
$pages = [];
foreach ($slugs as $slug) {
    $stmt = $pdo->prepare('SELECT * FROM pages WHERE slug = :slug');
    $stmt->execute(['slug' => $slug]);
    $pages[$slug] = $stmt->fetch() ?: ['slug' => $slug, 'title' => ucfirst($slug), 'content' => ''];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($slugs as $slug) {
        $title = trim($_POST[$slug . '_title'] ?? ucfirst($slug));
        $content = trim($_POST[$slug . '_content'] ?? '');
        $stmt = $pdo->prepare('REPLACE INTO pages (slug, title, content) VALUES (:slug, :title, :content)');
        $stmt->execute([
            'slug' => $slug,
            'title' => $title,
            'content' => $content,
        ]);
    }

    redirect('/admin/pages.php?view=pages');
}

include __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3">Pages</h1>
    <p class="text-muted">Customize content for About and Contact pages.</p>
</div>
<div class="card shadow-sm border-0">
    <div class="card-header bg-white">
        <h2 class="h5 mb-0">Page Content</h2>
    </div>
    <div class="card-body">
        <form method="post">
            <div class="row g-4">
                <?php foreach ($pages as $slug => $page): ?>
                    <div class="col-md-6">
                        <h3 class="h5 mb-3 text-success text-uppercase"><?= e($page['title']); ?></h3>
                        <div class="mb-3">
                            <label class="form-label">Title</label>
                            <input type="text" class="form-control" name="<?= e($slug); ?>_title" value="<?= e($page['title']); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Content</label>
                            <textarea class="form-control" name="<?= e($slug); ?>_content" rows="8"><?= e($page['content']); ?></textarea>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <button type="submit" class="btn btn-success">Save Changes</button>
        </form>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
