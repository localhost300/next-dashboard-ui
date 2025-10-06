<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['admin', 'super_admin']);

$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $body = trim($_POST['body'] ?? '');
    $imagePath = handle_upload('image') ?? ($_POST['existing_image'] ?? null);

    if (isset($_POST['id']) && $_POST['id'] !== '') {
        $stmt = $pdo->prepare('UPDATE news SET title = :title, body = :body, image_path = :image WHERE id = :id');
        $stmt->execute([
            'title' => $title,
            'body' => $body,
            'image' => $imagePath,
            'id' => (int) $_POST['id'],
        ]);
    } else {
        $stmt = $pdo->prepare('INSERT INTO news (title, body, image_path) VALUES (:title, :body, :image)');
        $stmt->execute([
            'title' => $title,
            'body' => $body,
            'image' => $imagePath,
        ]);
    }

    redirect('/admin/news.php?view=news');
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM news WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['delete']]);
    redirect('/admin/news.php?view=news');
}

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM news WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$news = $pdo->query('SELECT * FROM news ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">News Feed</h1>
        <p class="text-muted">Share announcements with patients and staff.</p>
    </div>
    <a class="btn btn-success" href="/admin/news.php?view=news">Create New</a>
</div>
<div class="row">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0"><?= $editing ? 'Edit Post' : 'Add Post'; ?></h2>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? ''); ?>">
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" name="title" class="form-control" required value="<?= e($editing['title'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Body</label>
                        <textarea name="body" class="form-control" rows="5" required><?= e($editing['body'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Featured Image</label>
                        <?php if (!empty($editing['image_path'])): ?>
                            <div class="mb-2">
                                <img src="<?= e($editing['image_path']); ?>" alt="" class="img-fluid rounded">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="image" class="form-control">
                        <input type="hidden" name="existing_image" value="<?= e($editing['image_path'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-success">Save Post</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Recent Posts</h2>
            </div>
            <div class="card-body">
                <?php if (!$news): ?>
                    <p class="text-muted">No news posts yet.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($news as $item): ?>
                            <div class="list-group-item py-3">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <h5 class="mb-1"><?= e($item['title']); ?></h5>
                                        <p class="text-muted small mb-2">Posted on <?= date('M j, Y', strtotime($item['created_at'])); ?></p>
                                        <p class="mb-0"><?= nl2br(e(mb_strimwidth($item['body'], 0, 180, '...'))); ?></p>
                                    </div>
                                    <div class="text-end">
                                        <a class="btn btn-sm btn-outline-success mb-2" href="/admin/news.php?view=news&edit=<?= (int) $item['id']; ?>">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="/admin/news.php?view=news&delete=<?= (int) $item['id']; ?>" onclick="return confirm('Delete this post?');">Delete</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
