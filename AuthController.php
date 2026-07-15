<?php
class AuthController
{
    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $pdo = Database::pdo();
            if ((int)$pdo->query('SELECT COUNT(*) FROM admins')->fetchColumn() === 0
                && trim($_POST['email'] ?? '') === 'admin@example.com'
                && ($_POST['password'] ?? '') === 'admin123') {
                $seed = $pdo->prepare('INSERT INTO admins (name,email,password,role) VALUES (?,?,?,?)');
                $seed->execute(['Administrator', 'admin@example.com', password_hash('admin123', PASSWORD_DEFAULT), 'admin']);
            }
            $stmt = $pdo->prepare('SELECT * FROM admins WHERE email = ? LIMIT 1');
            $stmt->execute([trim($_POST['email'] ?? '')]);
            $admin = $stmt->fetch();
            if ($admin && password_verify($_POST['password'] ?? '', $admin['password'])) {
                session_regenerate_id(true);
                $_SESSION['user'] = ['id' => $admin['id'], 'name' => $admin['name'], 'email' => $admin['email'], 'role' => $admin['role']];
                redirect('dashboard');
            }
            flash('error', 'Invalid email or password.');
        }
        render('auth/login');
    }

    public function logout(): void
    {
        session_destroy();
        redirect('login');
    }

    public function forgot(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $token = bin2hex(random_bytes(24));
            $stmt = Database::pdo()->prepare('UPDATE admins SET reset_token=?, reset_expires=DATE_ADD(NOW(), INTERVAL 30 MINUTE) WHERE email=?');
            $stmt->execute([$token, trim($_POST['email'] ?? '')]);
            flash('success', 'Reset token created. In production, email this token. Token: ' . $token);
        }
        render('auth/forgot');
    }

    public function reset(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = Database::pdo()->prepare('UPDATE admins SET password=?, reset_token=NULL, reset_expires=NULL WHERE reset_token=? AND reset_expires > NOW()');
            $stmt->execute([password_hash($_POST['password'] ?? '', PASSWORD_DEFAULT), trim($_POST['token'] ?? '')]);
            flash($stmt->rowCount() ? 'success' : 'error', $stmt->rowCount() ? 'Password reset successfully.' : 'Invalid or expired token.');
            redirect('login');
        }
        render('auth/reset');
    }

    public function changePassword(): void
    {
        Auth::requireLogin();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = Database::pdo()->prepare('SELECT password FROM admins WHERE id=?');
            $stmt->execute([Auth::user()['id']]);
            $current = $stmt->fetchColumn();
            if ($current && password_verify($_POST['current_password'] ?? '', $current)) {
                $stmt = Database::pdo()->prepare('UPDATE admins SET password=? WHERE id=?');
                $stmt->execute([password_hash($_POST['new_password'] ?? '', PASSWORD_DEFAULT), Auth::user()['id']]);
                flash('success', 'Password changed.');
            } else {
                flash('error', 'Current password is incorrect.');
            }
        }
        render('auth/change_password');
    }
}
