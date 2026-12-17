<?php require 'config.php';
if (current_user())
    redirect('index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = strtolower(trim($_POST['email'] ?? ''));
    $phone = trim($_POST['phone'] ?? '');
    $license = trim($_POST['license_no'] ?? '');
    $pass = $_POST['password'] ?? '';
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
        $error = 'Enter a valid name and email. Password must be at least 8 characters.';
    } else {
        try {
            $s = $pdo->prepare('INSERT INTO users(name,email,password,phone,license_no) VALUES(?,?,?,?,?)');
            $s->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT), $phone, $license]);
            $_SESSION['user'] = ['id' => $pdo->lastInsertId(), 'name' => $name, 'email' => $email, 'role' => 'customer'];
            flash('Your account is ready. Welcome to DriveEase!');
            redirect('index.php');
        } catch (PDOException $e) {
            $error = 'This email is already registered.';
        }
    }
}
$pageTitle = 'Create account';
require 'includes/header.php'; ?>
<div class="auth">
    <div class="panel">
        <h1>Create your account</h1>
        <p class="muted">Join DriveEase to reserve and manage your rentals.</p><?php if ($error): ?>
            <div class="alert error"><?= e($error) ?></div><?php endif; ?>
        <form method="post">
            <div class="field"><label>Full name</label><input name="name" required value="<?= e($_POST['name'] ?? '') ?>">
            </div>
            <div class="field"><label>Email address</label><input type="email" name="email" required
                    value="<?= e($_POST['email'] ?? '') ?>"></div>
            <div class="field"><label>Phone number</label><input name="phone"></div>
            <div class="field"><label>Driving license number</label><input name="license_no"></div>
            <div class="field"><label>Password (minimum 8 characters)</label><input type="password" name="password"
                    minlength="8" required></div><button class="btn" type="submit">Create account</button>
        </form>
        <p class="muted">Already registered? <a href="login.php" style="color:#315efb">Sign in</a></p>
    </div>
</div><?php require 'includes/footer.php'; ?>