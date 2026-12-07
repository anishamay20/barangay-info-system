<?php
require 'config/database.php';
require_admin();
$page_title = 'Admin Dashboard';

$counts = [
    'services'      => $conn->query("SELECT COUNT(*) c FROM services")->fetch_assoc()['c'],
    'officials'     => $conn->query("SELECT COUNT(*) c FROM officials")->fetch_assoc()['c'],
    'hotlines'      => $conn->query("SELECT COUNT(*) c FROM hotlines")->fetch_assoc()['c'],
    'announcements' => $conn->query("SELECT COUNT(*) c FROM announcements")->fetch_assoc()['c'],
    'users'         => $conn->query("SELECT COUNT(*) c FROM users WHERE role='resident'")->fetch_assoc()['c'],
];
include 'includes/header.php';
?>
<div class="container">
    <div class="dash-header">
        <h1>Admin Panel</h1>
        <p>Manage barangay services, officials, hotlines, and announcements.</p>
    </div>

    <div class="grid" style="margin-bottom:30px;">
        <div class="card"><h3><?= $counts['services'] ?></h3><p>Services</p></div>
        <div class="card"><h3><?= $counts['officials'] ?></h3><p>Officials</p></div>
        <div class="card"><h3><?= $counts['hotlines'] ?></h3><p>Hotlines</p></div>
        <div class="card"><h3><?= $counts['announcements'] ?></h3><p>Announcements</p></div>
        <div class="card"><h3><?= $counts['users'] ?></h3><p>Registered Residents</p></div>
    </div>

    <div class="tab-bar">
        <a href="admin_dashboard.php?tab=services" class="tab-btn <?= ($_GET['tab'] ?? 'services') === 'services' ? 'active' : '' ?>">Manage Services</a>
        <a href="admin_dashboard.php?tab=officials" class="tab-btn <?= ($_GET['tab'] ?? '') === 'officials' ? 'active' : '' ?>">Manage Officials</a>
        <a href="admin_dashboard.php?tab=hotlines" class="tab-btn <?= ($_GET['tab'] ?? '') === 'hotlines' ? 'active' : '' ?>">Manage Hotlines</a>
        <a href="admin_dashboard.php?tab=announcements" class="tab-btn <?= ($_GET['tab'] ?? '') === 'announcements' ? 'active' : '' ?>">Manage Announcements</a>
    </div>

    <?php
    $tab = $_GET['tab'] ?? 'services';
    if ($tab === 'services') {
        $rows = $conn->query("SELECT * FROM services ORDER BY id DESC");
        echo '<div class="table-wrap"><table><tr><th>ID</th><th>Title</th><th>Description</th><th>Requirements</th><th>Actions</th></tr>';
        while ($r = $rows->fetch_assoc()) {
            echo '<tr><td>' . $r['id'] . '</td><td>' . e($r['title']) . '</td><td>' . e($r['description']) . '</td><td>' . e($r['requirements']) . '</td>
            <td><a class="btn-primary btn-sm" href="admin_manage.php?type=service&action=edit&id=' . $r['id'] . '">Edit</a>
            <a class="btn-primary btn-sm btn-danger" href="admin_manage.php?type=service&action=delete&id=' . $r['id'] . '" onclick="return confirm(\'Delete this service?\')">Delete</a></td></tr>';
        }
        echo '</table></div>';
        echo '<p style="margin-top:15px;"><a class="btn-primary btn-sm" href="admin_manage.php?type=service&action=add">+ Add New Service</a></p>';
    } elseif ($tab === 'officials') {
        $rows = $conn->query("SELECT * FROM officials ORDER BY id ASC");
        echo '<div class="table-wrap"><table><tr><th>ID</th><th>Name</th><th>Position</th><th>Contact</th><th>Actions</th></tr>';
        while ($r = $rows->fetch_assoc()) {
            echo '<tr><td>' . $r['id'] . '</td><td>' . e($r['name']) . '</td><td>' . e($r['position']) . '</td><td>' . e($r['contact']) . '</td>
            <td><a class="btn-primary btn-sm" href="admin_manage.php?type=official&action=edit&id=' . $r['id'] . '">Edit</a>
            <a class="btn-primary btn-sm btn-danger" href="admin_manage.php?type=official&action=delete&id=' . $r['id'] . '" onclick="return confirm(\'Delete?\')">Delete</a></td></tr>';
        }
        echo '</table></div>';
        echo '<p style="margin-top:15px;"><a class="btn-primary btn-sm" href="admin_manage.php?type=official&action=add">+ Add New Official</a></p>';
    } elseif ($tab === 'hotlines') {
        $rows = $conn->query("SELECT * FROM hotlines ORDER BY id ASC");
        echo '<div class="table-wrap"><table><tr><th>ID</th><th>Agency</th><th>Number</th><th>Description</th><th>Actions</th></tr>';
        while ($r = $rows->fetch_assoc()) {
            echo '<tr><td>' . $r['id'] . '</td><td>' . e($r['agency']) . '</td><td>' . e($r['number']) . '</td><td>' . e($r['description']) . '</td>
            <td><a class="btn-primary btn-sm" href="admin_manage.php?type=hotline&action=edit&id=' . $r['id'] . '">Edit</a>
            <a class="btn-primary btn-sm btn-danger" href="admin_manage.php?type=hotline&action=delete&id=' . $r['id'] . '" onclick="return confirm(\'Delete?\')">Delete</a></td></tr>';
        }
        echo '</table></div>';
        echo '<p style="margin-top:15px;"><a class="btn-primary btn-sm" href="admin_manage.php?type=hotline&action=add">+ Add New Hotline</a></p>';
    } elseif ($tab === 'announcements') {
        $rows = $conn->query("SELECT * FROM announcements ORDER BY date_posted DESC");
        echo '<div class="table-wrap"><table><tr><th>ID</th><th>Title</th><th>Content</th><th>Date</th><th>Actions</th></tr>';
        while ($r = $rows->fetch_assoc()) {
            echo '<tr><td>' . $r['id'] . '</td><td>' . e($r['title']) . '</td><td>' . e(substr($r['content'],0,80)) . '...</td><td>' . $r['date_posted'] . '</td>
            <td><a class="btn-primary btn-sm" href="admin_manage.php?type=announcement&action=edit&id=' . $r['id'] . '">Edit</a>
            <a class="btn-primary btn-sm btn-danger" href="admin_manage.php?type=announcement&action=delete&id=' . $r['id'] . '" onclick="return confirm(\'Delete?\')">Delete</a></td></tr>';
        }
        echo '</table></div>';
        echo '<p style="margin-top:15px;"><a class="btn-primary btn-sm" href="admin_manage.php?type=announcement&action=add">+ Add New Announcement</a></p>';
    }
    ?>
</div>
<?php include 'includes/footer.php'; ?>