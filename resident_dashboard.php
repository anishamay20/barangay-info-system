<?php
require 'config/database.php';
require_login();
if ($_SESSION['role'] === 'admin') { header('Location: admin_dashboard.php'); exit; }

$page_title = 'Resident Dashboard';
$services      = $conn->query("SELECT * FROM services ORDER BY id DESC");
$officials     = $conn->query("SELECT * FROM officials ORDER BY id ASC");
$hotlines      = $conn->query("SELECT * FROM hotlines ORDER BY id ASC");
$announcements = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");
include 'includes/header.php';
?>
<div class="container">
    <div class="dash-header">
        <h1>Welcome, <?= e($_SESSION['fullname']) ?>!</h1>
        <p>Resident Portal — view barangay services, officials, hotlines, and announcements (read-only).</p>
    </div>

    <div class="tab-bar">
        <a href="#r-services" class="tab-btn active">Services</a>
        <a href="#r-officials" class="tab-btn">Officials</a>
        <a href="#r-hotlines" class="tab-btn">Hotlines</a>
        <a href="#r-announcements" class="tab-btn">Announcements</a>
    </div>

    <section class="section" id="r-services" style="padding-top:0;">
        <h2 class="section-title">Barangay Services</h2>
        <div class="grid">
            <?php while ($s = $services->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($s['title']) ?></h3>
                    <p><?= e($s['description']) ?></p>
                    <?php if ($s['requirements']): ?><div class="req"><strong>Requirements:</strong> <?= e($s['requirements']) ?></div><?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="section alt-section" id="r-officials">
        <h2 class="section-title">Barangay Officials</h2>
        <div class="grid">
            <?php while ($o = $officials->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($o['name']) ?></h3>
                    <p><strong><?= e($o['position']) ?></strong></p>
                    <p class="meta">📞 <?= e($o['contact'] ?: 'N/A') ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="section" id="r-hotlines">
        <h2 class="section-title">Emergency Hotlines</h2>
        <div class="grid">
            <?php while ($h = $hotlines->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($h['agency']) ?></h3>
                    <p style="font-size:1.3rem;font-weight:700;color:#dc2626;"><?= e($h['number']) ?></p>
                    <p class="meta"><?= e($h['description']) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>

    <section class="section alt-section" id="r-announcements">
        <h2 class="section-title">Announcements</h2>
        <div class="grid">
            <?php while ($a = $announcements->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($a['title']) ?></h3>
                    <p><?= nl2br(e($a['content'])) ?></p>
                    <p class="meta">📅 <?= date('F j, Y', strtotime($a['date_posted'])) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </section>
</div>
<?php include 'includes/footer.php'; ?>