<?php require 'config.php';
if (current_user())
    redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $pdo->prepare('SELECT * FROM users WHERE email=?');
    $s->execute([strtolower(trim($_POST['email'] ?? ''))]);
    $u = $s->fetch();
    if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id' => $u['id'], 'name' => $u['name'], 'email' => $u['email'], 'role' => $u['role']];
        redirect($u['role'] === 'admin' ? 'admin/index.php' : 'index.php');
    }
    $error = 'Email or password is incorrect.';
}
$pageTitle = 'Sign in';
require 'includes/header.php'; ?>
<div class="auth">
    <div class="panel">
        <h1>Welcome back</h1>
        <p class="muted">Sign in to continue to your DriveEase account.</p><?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <div class="field"><label>Email address</label><input type="email" name="email" required></div>
            <div class="field"><label>Password</label><input type="password" name="password" required></div><button
                class="btn">Sign in</button>
        </form>
</div><?php require 'includes/footer.php'; ?>