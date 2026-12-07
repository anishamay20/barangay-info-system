<?php
require 'config/database.php';
require_admin();

$type   = $_GET['type']   ?? 'service';
$action = $_GET['action'] ?? 'add';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Handle DELETE
if ($action === 'delete' && $id > 0) {
    $table = match($type) {
        'service'      => 'services',
        'official'     => 'officials',
        'hotline'      => 'hotlines',
        'announcement' => 'announcements',
        default        => null
    };
    if ($table) {
        $conn->query("DELETE FROM $table WHERE id=$id");
        set_flash('success', 'Record deleted successfully.');
    }
    header('Location: admin_dashboard.php?tab=' . ($type === 'service' ? 'services' : ($type === 'official' ? 'officials' : ($type === 'hotline' ? 'hotlines' : 'announcements'))));
    exit;
}

$page_title = ucfirst($action) . ' ' . ucfirst($type);
$record = [];

// Fetch existing record if editing
if ($action === 'edit' && $id > 0) {
    $table = match($type) {
        'service'      => 'services',
        'official'     => 'officials',
        'hotline'      => 'hotlines',
        'announcement' => 'announcements',
        default        => null
    };
    $res = $conn->query("SELECT * FROM $table WHERE id=$id");
    $record = $res->fetch_assoc();
    if (!$record) { header('Location: admin_dashboard.php'); exit; }
}

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($type === 'service') {
        $title = trim($_POST['title']);
        $desc  = trim($_POST['description']);
        $req   = trim($_POST['requirements']);
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO services (title,description,requirements) VALUES (?,?,?)");
            $stmt->bind_param('sss', $title, $desc, $req);
        } else {
            $stmt = $conn->prepare("UPDATE services SET title=?,description=?,requirements=? WHERE id=?");
            $stmt->bind_param('sssi', $title, $desc, $req, $id);
        }
    } elseif ($type === 'official') {
        $name = trim($_POST['name']);
        $pos  = trim($_POST['position']);
        $con  = trim($_POST['contact']);
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO officials (name,position,contact) VALUES (?,?,?)");
            $stmt->bind_param('sss', $name, $pos, $con);
        } else {
            $stmt = $conn->prepare("UPDATE officials SET name=?,position=?,contact=? WHERE id=?");
            $stmt->bind_param('sssi', $name, $pos, $con, $id);
        }
    } elseif ($type === 'hotline') {
        $ag  = trim($_POST['agency']);
        $num = trim($_POST['number']);
        $ds  = trim($_POST['description']);
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO hotlines (agency,number,description) VALUES (?,?,?)");
            $stmt->bind_param('sss', $ag, $num, $ds);
        } else {
            $stmt = $conn->prepare("UPDATE hotlines SET agency=?,number=?,description=? WHERE id=?");
            $stmt->bind_param('sssi', $ag, $num, $ds, $id);
        }
    } elseif ($type === 'announcement') {
        $t = trim($_POST['title']);
        $c = trim($_POST['content']);
        if ($action === 'add') {
            $stmt = $conn->prepare("INSERT INTO announcements (title,content) VALUES (?,?)");
            $stmt->bind_param('ss', $t, $c);
        } else {
            $stmt = $conn->prepare("UPDATE announcements SET title=?,content=? WHERE id=?");
            $stmt->bind_param('ssi', $t, $c, $id);
        }
    }
    if (isset($stmt) && $stmt->execute()) {
        set_flash('success', ucfirst($type) . ' saved successfully.');
    } else {
        set_flash('error', 'Save failed: ' . ($conn->error));
    }
    header('Location: admin_dashboard.php?tab=' . ($type === 'service' ? 'services' : ($type === 'official' ? 'officials' : ($type === 'hotline' ? 'hotlines' : 'announcements'))));
    exit;
}

include 'includes/header.php';
?>
<div class="container">
    <div class="form-wrap" style="max-width:640px;">
        <h2><?= ucfirst($action) ?> <?= ucfirst($type) ?></h2>
        <p class="subtitle">Fill in the details below.</p>
        <form method="POST">
            <?php if ($type === 'service'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?= e($record['title'] ?? '') ?>"></div>
                <div class="form-group"><label>Description *</label><textarea name="description" required><?= e($record['description'] ?? '') ?></textarea></div>
                <div class="form-group"><label>Requirements</label><textarea name="requirements"><?= e($record['requirements'] ?? '') ?></textarea></div>
            <?php elseif ($type === 'official'): ?>
                <div class="form-group"><label>Name *</label><input type="text" name="name" required value="<?= e($record['name'] ?? '') ?>"></div>
                <div class="form-group"><label>Position *</label><input type="text" name="position" required value="<?= e($record['position'] ?? '') ?>"></div>
                <div class="form-group"><label>Contact</label><input type="text" name="contact" value="<?= e($record['contact'] ?? '') ?>"></div>
            <?php elseif ($type === 'hotline'): ?>
                <div class="form-group"><label>Agency *</label><input type="text" name="agency" required value="<?= e($record['agency'] ?? '') ?>"></div>
                <div class="form-group"><label>Number *</label><input type="text" name="number" required value="<?= e($record['number'] ?? '') ?>"></div>
                <div class="form-group"><label>Description</label><input type="text" name="description" value="<?= e($record['description'] ?? '') ?>"></div>
            <?php elseif ($type === 'announcement'): ?>
                <div class="form-group"><label>Title *</label><input type="text" name="title" required value="<?= e($record['title'] ?? '') ?>"></div>
                <div class="form-group"><label>Content *</label><textarea name="content" required><?= e($record['content'] ?? '') ?></textarea></div>
            <?php endif; ?>
            <button type="submit" class="btn-primary">Save</button>
            <a href="admin_dashboard.php" class="btn-primary btn-sm" style="background:#64748b;display:inline-block;text-align:center;margin-top:8px;text-decoration:none;">Cancel</a>
        </form>
    </div>
</div>
<?php include 'includes/footer.php'; ?>