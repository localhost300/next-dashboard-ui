<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['super_admin']);

$pdo = get_db_connection();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $role = trim($_POST['role'] ?? 'doctor');

    if (!empty($_POST['id'])) {
        $params = [
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'id' => (int) $_POST['id'],
        ];
        $sql = 'UPDATE users SET name = :name, email = :email, role = :role';
        if (!empty($_POST['password'])) {
            $params['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $sql .= ', password_hash = :password';
        }
        $sql .= ' WHERE id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
    } else {
        $stmt = $pdo->prepare('INSERT INTO users (name, email, role, password_hash) VALUES (:name, :email, :role, :password)');
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'role' => $role,
            'password' => password_hash($_POST['password'] ?? 'changeme', PASSWORD_DEFAULT),
        ]);
    }

    redirect('/admin/users.php?view=users');
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    if ($id === (int) $_SESSION['user']['id']) {
        redirect('/admin/users.php?view=users');
    }
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = :id');
    $stmt->execute(['id' => $id]);
    redirect('/admin/users.php?view=users');
}

$editing = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM users WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['edit']]);
    $editing = $stmt->fetch();
}

$users = $pdo->query('SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3">User Management</h1>
    <p class="text-muted">Create and manage admins, doctors, and receptionists.</p>
</div>
<div class="row">
    <div class="col-lg-5">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0"><?= $editing ? 'Edit User' : 'Add User'; ?></h2>
            </div>
            <div class="card-body">
                <form method="post">
                    <input type="hidden" name="id" value="<?= e($editing['id'] ?? ''); ?>">
                    <div class="mb-3">
                        <label class="form-label">Name</label>
                        <input type="text" name="name" class="form-control" required value="<?= e($editing['name'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required value="<?= e($editing['email'] ?? ''); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-select" required>
                            <?php foreach (['super_admin' => 'Super Admin', 'admin' => 'Admin', 'doctor' => 'Doctor', 'receptionist' => 'Receptionist'] as $value => $label): ?>
                                <option value="<?= e($value); ?>" <?= (($editing['role'] ?? '') === $value) ? 'selected' : ''; ?>><?= e($label); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password <?= $editing ? '<span class="text-muted">(leave blank to keep current)</span>' : ''; ?></label>
                        <input type="password" name="password" class="form-control" <?= $editing ? '' : 'required'; ?>>
                    </div>
                    <button type="submit" class="btn btn-success">Save User</button>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white">
                <h2 class="h5 mb-0">Team Members</h2>
            </div>
            <div class="card-body">
                <?php if (!$users): ?>
                    <p class="text-muted">No users found.</p>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Joined</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= e($user['name']); ?></td>
                                        <td><?= e($user['email']); ?></td>
                                        <td class="text-capitalize"><?= e(str_replace('_', ' ', $user['role'])); ?></td>
                                        <td><?= date('M j, Y', strtotime($user['created_at'])); ?></td>
                                        <td class="text-end">
                                            <a class="btn btn-sm btn-outline-success" href="/admin/users.php?view=users&edit=<?= (int) $user['id']; ?>">Edit</a>
                                            <?php if ($user['id'] !== (int) $_SESSION['user']['id']): ?>
                                                <a class="btn btn-sm btn-outline-danger" href="/admin/users.php?view=users&delete=<?= (int) $user['id']; ?>" onclick="return confirm('Delete this user?');">Delete</a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
