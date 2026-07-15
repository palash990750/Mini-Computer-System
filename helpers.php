<?php

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function url(string $route = ''): string
{
    return 'index.php' . ($route ? '?r=' . urlencode($route) : '');
}

function asset_url(string $path): string
{
    return (defined('PUBLIC_URL') ? PUBLIC_URL : 'public/') . ltrim($path, '/');
}

function file_url(?string $path): string
{
    $path = ltrim((string)$path, '/');

    if ($path === '') {
        return '';
    }

    return str_starts_with($path, 'public/')
        ? $path
        : asset_url($path);
}

function redirect(string $route): void
{
    header('Location: ' . url($route));
    exit;
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf'];
}

function verify_csrf(): void
{
    if (
        $_SERVER['REQUEST_METHOD'] === 'POST'
        && !hash_equals($_SESSION['csrf'] ?? '', $_POST['_csrf'] ?? '')
    ) {
        http_response_code(419);
        exit('Invalid security token.');
    }
}

function flash(string $key, ?string $message = null): ?string
{
    if ($message !== null) {
        $_SESSION['flash'][$key] = $message;
        return null;
    }

    $value = $_SESSION['flash'][$key] ?? null;

    unset($_SESSION['flash'][$key]);

    return $value;
}

function render(string $view, array $data = []): void
{
    extract($data);

    $config = require __DIR__ . '/../../config/config.php';

    $viewFile = __DIR__ . '/../Views/' . $view . '.php';

    require __DIR__ . '/../Views/layouts/app.php';
}

/*
|--------------------------------------------------------------------------
| FIXED NEXT CODE FUNCTION
|--------------------------------------------------------------------------
| Customer Code:
| CUST000001
| CUST000002
| CUST000003
|--------------------------------------------------------------------------
*/

function next_code(string $prefix, string $table, string $column): string
{
    $pdo = Database::pdo();

    $stmt = $pdo->query("
        SELECT id
        FROM {$table}
        ORDER BY id DESC
        LIMIT 1
    ");

    $lastId = (int)$stmt->fetchColumn();

    $nextId = $lastId + 1;

    return $prefix . str_pad((string)$nextId, 6, '0', STR_PAD_LEFT);
}

function upload_file(string $field, string $folder): ?string
{
    if (empty($_FILES[$field]['name'])) {
        return null;
    }

    $config = require __DIR__ . '/../../config/config.php';

    $file = $_FILES[$field];

    if (
        $file['error'] !== UPLOAD_ERR_OK
        || $file['size'] > $config['upload_max_bytes']
    ) {
        throw new RuntimeException(
            'Upload failed or file is too large.'
        );
    }

    $ext = strtolower(
        pathinfo($file['name'], PATHINFO_EXTENSION)
    );

    if (!in_array($ext, $config['allowed_uploads'], true)) {
        throw new RuntimeException(
            'Only PDF, JPG, PNG, and DOCX files are allowed.'
        );
    }

    $safeName = bin2hex(random_bytes(12)) . '.' . $ext;

    $relative =
        'uploads/' .
        trim($folder, '/') .
        '/' .
        $safeName;

    $target =
        (defined('PUBLIC_PATH')
            ? PUBLIC_PATH
            : __DIR__ . '/../../public')
        . '/'
        . $relative;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException(
            'Could not save uploaded file.'
        );
    }

    return $relative;
}

function receipt_no(int $id): string
{
    return 'RCP-' .
        date('Y') .
        '-' .
        str_pad((string)$id, 6, '0', STR_PAD_LEFT);
}