<?php $u = current_user();
$pageTitle = $pageTitle ?? APP_NAME;
$base = isset($assetPrefix) ? $assetPrefix : ''; ?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?= e($pageTitle) ?> | <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= $base ?>assets/style.css">
</head>

<body>
    <header class="topbar"><a class="brand" href="<?= $base ?>index.php"><span class="brand-mark">D</span> DriveEase</a>
        <nav><a href="<?= $base ?>cars.php">Explore cars</a><?php if ($u): ?><a href="<?= $base ?>my-bookings.php">My
                    bookings</a><?php if ($u['role'] === 'admin'): ?><a
                        href="<?= isset($assetPrefix) ? 'index.php' : 'admin/index.php' ?>">Admin</a><?php endif; ?><span
                    class="nav-user">Hi, <?= e($u['name']) ?></span><a class="nav-cta" href="<?= $base ?>logout.php">Sign
                    out</a><?php else: ?><a href="<?= $base ?>login.php">Sign in</a><a class="nav-cta"
                    href="<?= $base ?>register.php">Create account</a><?php endif; ?></nav>
    </header>
    <main class="container"><?php show_flash(); ?>