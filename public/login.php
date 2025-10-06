<?php
require_once __DIR__ . '/../config/bootstrap.php';

if (is_logged_in()) {
    redirect('/admin/dashboard.php');
}

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pdo = get_db_connection();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        redirect('/admin/dashboard.php');
    } else {
        $error = 'Invalid credentials. Please try again.';
    }
}

$siteName = get_setting('site_name', 'GreenLife Hospital');
$primaryColor = get_setting('primary_color', '#1a7f4d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteName); ?> &mdash; Sign In</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        body { background: linear-gradient(135deg, <?= e($primaryColor); ?>, #0d4f2e); }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
    <div class="card shadow-lg border-0" style="min-width: 320px; max-width: 420px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <?php if ($logo = get_setting('logo_path')): ?>
                    <img src="<?= e($logo); ?>" alt="<?= e($siteName); ?>" class="img-fluid" style="max-height: 64px;">
                <?php else: ?>
                    <h1 class="h4 text-success mb-0"><?= e($siteName); ?></h1>
                <?php endif; ?>
                <p class="text-muted">Secure access for staff and administrators.</p>
            </div>
            <?php if ($error): ?>
                <div class="alert alert-danger"><?= e($error); ?></div>
            <?php endif; ?>
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Sign In</button>
            </form>
        </div>
    </div>
</body>
</html>
