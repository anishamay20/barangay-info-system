<?php
require 'config/database.php';

$page_title = 'Home';

// Fetch data for display
$services = $conn->query("SELECT * FROM services ORDER BY id DESC");
$officials = $conn->query("SELECT * FROM officials ORDER BY id ASC");
$hotlines = $conn->query("SELECT * FROM hotlines ORDER BY id ASC");
$announcements = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");

include 'includes/header.php';
?>

<section class="hero">
    <h1>Welcome to the Barangay Information System</h1>
    <p>Your one-stop portal for barangay services, officials, emergency hotlines, and the latest announcements — accessible anytime, anywhere.</p>
    <?php if (!isset($_SESSION['user_id'])): ?>
        <a href="register.php" class="btn-cta">Register as Resident</a>
        <a href="login.php" class="btn-secondary">Login</a>
    <?php else: ?>
        <a href="<?= $_SESSION['role'] === 'admin' ? 'admin_dashboard.php' : 'resident_dashboard.php' ?>" class="btn-cta">Go to Dashboard</a>
    <?php endif; ?>
</section>

<section class="section" id="services">
    <div class="container">
        <h2 class="section-title">Barangay Services</h2>
        <p class="section-sub">Requirements and details for each service offered by the barangay.</p>
        <div class="grid">
            <?php while ($s = $services->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($s['title']) ?></h3>
                    <p><?= e($s['description']) ?></p>
                    <?php if (!empty($s['requirements'])): ?>
                        <div class="req"><strong>Requirements:</strong> <?= e($s['requirements']) ?></div>
                    <?php endif; ?>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="section alt-section" id="officials">
    <div class="container">
        <h2 class="section-title">Barangay Officials</h2>
        <p class="section-sub">Meet the dedicated officials serving our community.</p>
        <div class="grid">
            <?php while ($o = $officials->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($o['name']) ?></h3>
                    <p><strong><?= e($o['position']) ?></strong></p>
                    <p class="meta">📞 <?= e($o['contact'] ?: 'N/A') ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="section" id="hotlines">
    <div class="container">
        <h2 class="section-title">Emergency Hotlines</h2>
        <p class="section-sub">Save these numbers — they could save a life.</p>
        <div class="grid">
            <?php while ($h = $hotlines->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($h['agency']) ?></h3>
                    <p style="font-size:1.3rem;font-weight:700;color:#dc2626;"><?= e($h['number']) ?></p>
                    <p class="meta"><?= e($h['description']) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<section class="section alt-section" id="announcements">
    <div class="container">
        <h2 class="section-title">Latest Announcements</h2>
        <p class="section-sub">Stay informed with barangay news and advisories.</p>
        <div class="grid">
            <?php while ($a = $announcements->fetch_assoc()): ?>
                <div class="card">
                    <h3><?= e($a['title']) ?></h3>
                    <p><?= nl2br(e($a['content'])) ?></p>
                    <p class="meta">📅 <?= date('F j, Y', strtotime($a['date_posted'])) ?></p>
                </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>