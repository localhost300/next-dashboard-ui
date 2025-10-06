<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login();

$pdo = get_db_connection();

$stats = [
    'news_count' => $pdo->query('SELECT COUNT(*) FROM news')->fetchColumn(),
    'doctor_count' => $pdo->query('SELECT COUNT(*) FROM doctors')->fetchColumn(),
    'messages_count' => $pdo->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
    'users_count' => $pdo->query('SELECT COUNT(*) FROM users')->fetchColumn(),
];

include __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h1 class="h3">Dashboard</h1>
        <p class="text-muted">Monitor hospital site performance and activity.</p>
    </div>
</div>
<div class="row g-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">News Posts</h6>
                <p class="display-6 mb-0"><?= (int) $stats['news_count']; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Doctors</h6>
                <p class="display-6 mb-0"><?= (int) $stats['doctor_count']; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Messages</h6>
                <p class="display-6 mb-0"><?= (int) $stats['messages_count']; ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-uppercase text-muted">Users</h6>
                <p class="display-6 mb-0"><?= (int) $stats['users_count']; ?></p>
            </div>
        </div>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
