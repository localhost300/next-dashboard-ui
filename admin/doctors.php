<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['admin', 'super_admin']);

$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $speciality = trim($_POST['speciality'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $photo = handle_upload('photo') ?? ($_POST['existing_photo'] ?? null);

    $payload = [
        'name' => $name,
        'speciality' => $speciality,
        'bio' => $bio,
        'email' => $email,
        'phone' => $phone,
        'photo' => $photo,
    ];

    if (!empty($_POST['id'])) {
        $payload['id'] = (int) $_POST['id'];
        $stmt = $pdo->prepare('UPDATE doctors SET name = :name, speciality = :speciality, bio = :bio, email = :email, phone = :phone, photo_path = :photo WHERE id = :id');
        $stmt->execute($payload);
    } else {
        $stmt = $pdo->prepare('INSERT INTO doctors (name, speciality, bio, email, phone, photo_path) VALUES (:name, :speciality, :bio, :email, :phone, :photo)');
        $stmt->execute($payload);
    }

    redirect('/admin/doctors.php?view=doctors');
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM doctors WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['delete']]);
    redirect('/admin/doctors.php?view=doctors');
}

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM doctors WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$doctors = $pdo->query('SELECT * FROM doctors ORDER BY name')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Doctors</h1>
        <p class="text-muted">Manage the medical specialists displayed on the site.</p>
    </div>
    <a class="btn btn-success" href="/admin/doctors.php?view=doctors">Add Doctor</a>
</div>
<div class="row">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0"><?= $editing ? 'Edit Doctor' : 'Add Doctor'; ?></h2>
            </div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? ''); ?>">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($editing['name'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Speciality</label>
                        <input type="text" name="speciality" class="form-control" required value="<?= e($editing['speciality'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bio</label>
                        <textarea name="bio" rows="4" class="form-control" required><?= e($editing['bio'] ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?= e($editing['email'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="<?= e($editing['phone'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo</label>
                        <?php if (!empty($editing['photo_path'])): ?>
                            <div class="mb-2">
                                <img src="<?= e($editing['photo_path']); ?>" alt="" class="img-fluid rounded">
                            </div>
                        <?php endif; ?>
                        <input type="file" name="photo" class="form-control">
                        <input type="hidden" name="existing_photo" value="<?= e($editing['photo_path'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-success">Save Doctor</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Team Directory</h2>
            </div>
            <div class="card-body">
                <?php if (!$doctors): ?>
                    <p class="text-muted">No doctors have been added yet.</p>
                <?php else: ?>
                    <div class="list-group list-group-flush">
                        <?php foreach ($doctors as $doctor): ?>
                            <div class="list-group-item py-3">
                                <div class="d-flex align-items-center gap-3">
                                    <?php if ($doctor['photo_path']): ?>
                                        <img src="<?= e($doctor['photo_path']); ?>" alt="<?= e($doctor['name']); ?>" class="rounded-circle" width="60" height="60">
                                    <?php else: ?>
                                        <div class="rounded-circle bg-success-subtle d-flex align-items-center justify-content-center" style="width:60px;height:60px;">
                                            <span class="text-success fw-bold"><?= strtoupper(substr($doctor['name'], 0, 1)); ?></span>
                                        </div>
                                    <?php endif; ?>
                                    <div class="flex-fill">
                                        <h5 class="mb-0"><?= e($doctor['name']); ?></h5>
                                        <p class="text-muted mb-1"><?= e($doctor['speciality']); ?></p>
                                        <small class="text-muted">Email: <?= e($doctor['email']); ?> • Phone: <?= e($doctor['phone']); ?></small>
                                    </div>
                                    <div class="text-end">
                                        <a class="btn btn-sm btn-outline-success mb-2" href="/admin/doctors.php?view=doctors&edit=<?= (int) $doctor['id']; ?>">Edit</a>
                                        <a class="btn btn-sm btn-outline-danger" href="/admin/doctors.php?view=doctors&delete=<?= (int) $doctor['id']; ?>" onclick="return confirm('Remove this doctor?');">Delete</a>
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
