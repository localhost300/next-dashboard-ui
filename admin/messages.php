<?php
require_once __DIR__ . '/../config/bootstrap.php';
require_login(['admin', 'super_admin', 'receptionist']);

$pdo = get_db_connection();

if (isset($_GET['delete']) && $_SESSION['user']['role'] !== 'receptionist') {
    $stmt = $pdo->prepare('DELETE FROM contact_messages WHERE id = :id');
    $stmt->execute(['id' => (int) $_GET['delete']]);
    redirect('/admin/messages.php?view=messages');
}

$messages = $pdo->query('SELECT * FROM contact_messages ORDER BY created_at DESC')->fetchAll();

include __DIR__ . '/includes/header.php';
?>
<div class="mb-4">
    <h1 class="h3">Contact Messages</h1>
    <p class="text-muted">View inquiries submitted through the hospital website.</p>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <?php if (!$messages): ?>
            <p class="text-muted mb-0">No messages yet.</p>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Received</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= e($message['name']); ?></td>
                                <td><a href="mailto:<?= e($message['email']); ?>"><?= e($message['email']); ?></a></td>
                                <td><?= e($message['subject']); ?></td>
                                <td><?= date('M j, Y H:i', strtotime($message['created_at'])); ?></td>
                                <td class="text-end">
                                    <button class="btn btn-sm btn-outline-success" type="button" data-bs-toggle="collapse" data-bs-target="#message-<?= (int) $message['id']; ?>">View</button>
                                    <?php if ($_SESSION['user']['role'] !== 'receptionist'): ?>
                                        <a class="btn btn-sm btn-outline-danger" href="/admin/messages.php?view=messages&delete=<?= (int) $message['id']; ?>" onclick="return confirm('Delete this message?');">Delete</a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <tr class="collapse" id="message-<?= (int) $message['id']; ?>">
                                <td colspan="5" class="bg-success-subtle">
                                    <p class="mb-0"><?= nl2br(e($message['message'])); ?></p>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
