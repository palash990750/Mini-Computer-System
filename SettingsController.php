<?php
class SettingsController
{
    public function index(): void
    {
        Auth::requireAdmin();
        $backups = Database::pdo()->query('SELECT * FROM backups ORDER BY id DESC')->fetchAll();
        render('settings/index', compact('backups'));
    }

    public function backup(): void
    {
        Auth::requireAdmin();
        $file = 'backup-' . date('Ymd-His') . '.sql';
        $path = 'storage/backups/' . $file;
        $full = __DIR__ . '/../../' . $path;
        $schema = file_get_contents(__DIR__ . '/../../database/schema.sql');
        file_put_contents($full, "-- Structural backup. Use mysqldump for full data backup in production.\n" . $schema);
        $stmt = Database::pdo()->prepare('INSERT INTO backups (file_name,file_path,created_by) VALUES (?,?,?)');
        $stmt->execute([$file, $path, Auth::user()['id']]);
        flash('success', 'Backup file created.');
        redirect('settings');
    }

    public function downloadBackup(): void
    {
        Auth::requireAdmin();
        $stmt = Database::pdo()->prepare('SELECT * FROM backups WHERE id=?');
        $stmt->execute([(int)$_GET['id']]);
        $backup = $stmt->fetch() ?: exit('Backup not found.');
        $full = realpath(__DIR__ . '/../../' . $backup['file_path']);
        $base = realpath(__DIR__ . '/../../storage/backups');
        if (!$full || !$base || !str_starts_with($full, $base)) {
            exit('Invalid backup path.');
        }
        header('Content-Type: application/sql');
        header('Content-Disposition: attachment; filename="' . basename($backup['file_name']) . '"');
        readfile($full);
        exit;
    }
}
