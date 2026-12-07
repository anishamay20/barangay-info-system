<?php
// includes/header.php
$page_title = $page_title ?? 'Barangay Information System';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Official Barangay Information System - Access barangay services, officials, emergency hotlines, and announcements in one place.">
    <title><?= e($page_title) ?> | Barangay Information System</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="index.php" class="brand">
            <span class="brand-logo">🏛️</span>
            <span class="brand-text">Barangay Information System</span>
        </a>
        <nav class="main-nav">
            <a href="index.php#services">Services</a>
            <a href="index.php#officials">Officials</a>
            <a href="index.php#hotlines">Hotlines</a>
            <a href="index.php#announcements">Announcements</a>
            <?php if (isset($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="admin_dashboard.php">Admin Panel</a>
                <?php else: ?>
                    <a href="resident_dashboard.php">Dashboard</a>
                <?php endif; ?>
                <a href="logout.php" class="btn-logout">Logout (<?= e($_SESSION['username']) ?>)</a>
            <?php else: ?>
                <a href="login.php">Login</a>
                <a href="register.php" class="btn-cta">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main>
<?php if ($f = get_flash()): ?>
    <div class="container">
        <div class="alert alert-<?= e($f['type']) ?>"><?= e($f['msg']) ?></div>
    </div>
<?php endif; ?>