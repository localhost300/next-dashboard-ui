<?php

declare(strict_types=1);

function redirect(string $path): void
{
    header('Location: ' . $path);
    exit;
}

function is_logged_in(): bool
{
    return isset($_SESSION['user']);
}

function require_login(?array $roles = null): void
{
    if (!is_logged_in()) {
        redirect('/login.php');
    }

    if ($roles !== null && !in_array($_SESSION['user']['role'], $roles, true)) {
        http_response_code(403);
        echo 'You are not authorized to view this page.';
        exit;
    }
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function get_setting(string $key, string $default = ''): string
{
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('SELECT value FROM site_settings WHERE `key` = :key LIMIT 1');
    $stmt->execute(['key' => $key]);
    $row = $stmt->fetch();
    return $row['value'] ?? $default;
}

function set_setting(string $key, string $value): void
{
    $pdo = get_db_connection();
    $stmt = $pdo->prepare('REPLACE INTO site_settings (`key`, value) VALUES (:key, :value)');
    $stmt->execute(['key' => $key, 'value' => $value]);
}

function handle_upload(string $fieldName, string $targetDir = __DIR__ . '/../uploads/'): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] !== UPLOAD_ERR_OK) {
        return null;
    }

    if (!is_dir($targetDir)) {
        if (!mkdir($targetDir, 0755, true) && !is_dir($targetDir)) {
            throw new RuntimeException('Unable to create upload directory.');
        }
    }

    $filename = uniqid('', true) . '-' . preg_replace('/[^A-Za-z0-9.\-_]/', '', $_FILES[$fieldName]['name']);
    $targetPath = rtrim($targetDir, '/') . '/' . $filename;

    if (!move_uploaded_file($_FILES[$fieldName]['tmp_name'], $targetPath)) {
        throw new RuntimeException('Failed to move uploaded file.');
    }

    return '/uploads/' . $filename;
}

function active_nav(string $slug): string
{
    $current = $_GET['view'] ?? 'dashboard';
    return $current === $slug ? 'active' : '';
}
