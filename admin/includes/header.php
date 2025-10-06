<?php
require_once __DIR__ . '/../../config/bootstrap.php';
require_login();

$siteName = get_setting('site_name', 'GreenLife Hospital');
$primaryColor = get_setting('primary_color', '#1a7f4d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($siteName); ?> Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <style>
        :root {
            --primary-color: <?= e($primaryColor); ?>;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(180deg, var(--primary-color), #0d4f2e);
        }
        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 0.75rem 1.5rem;
        }
        .sidebar a.active, .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <nav class="col-md-2 sidebar d-flex flex-column py-3">
            <div class="px-3 mb-4">
                <a class="navbar-brand text-white fw-bold" href="/admin/dashboard.php"><?= e($siteName); ?></a>
                <p class="text-white-50 small mb-0">Welcome, <?= e($_SESSION['user']['name']); ?></p>
            </div>
            <a class="<?= active_nav('dashboard'); ?>" href="/admin/dashboard.php">Dashboard</a>
            <?php if (in_array($_SESSION['user']['role'], ['admin', 'super_admin'], true)): ?>
                <a class="<?= active_nav('news'); ?>" href="/admin/news.php?view=news">News Feed</a>
                <a class="<?= active_nav('doctors'); ?>" href="/admin/doctors.php?view=doctors">Doctors</a>
                <a class="<?= active_nav('pages'); ?>" href="/admin/pages.php?view=pages">Pages</a>
                <a class="<?= active_nav('settings'); ?>" href="/admin/settings.php?view=settings">Site Settings</a>
            <?php endif; ?>
            <?php if (in_array($_SESSION['user']['role'], ['admin', 'super_admin', 'receptionist'], true)): ?>
                <a class="<?= active_nav('messages'); ?>" href="/admin/messages.php?view=messages">Messages</a>
            <?php endif; ?>
            <?php if ($_SESSION['user']['role'] === 'super_admin'): ?>
                <a class="<?= active_nav('users'); ?>" href="/admin/users.php?view=users">User Management</a>
            <?php endif; ?>
            <a href="/logout.php" class="mt-auto px-3 text-white-50">Logout</a>
        </nav>
        <main class="col-md-10 ms-sm-auto px-md-4 py-4">
