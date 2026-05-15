<?php
require_once 'config.php';

$error   = '';
$success = '';
$action  = $_GET['action'] ?? 'dashboard';

// ── Auth ──────────────────────────────────────────────────────────────────────
if ($action === 'logout') {
    session_destroy();
    header('Location: admin.php');
    exit;
}

if (!isset($_SESSION['admin_logged_in'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
        if ($_POST['username'] === ADMIN_USERNAME && $_POST['password'] === ADMIN_PASSWORD) {
            $_SESSION['admin_logged_in'] = true;
            header('Location: admin.php');
            exit;
        } else {
            $error = 'Invalid credentials.';
        }
    }
    // Show login page
    ?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Vehicle Auth</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="gate-body">
    <div class="grid-bg"></div>
    <header class="site-header">
        <div class="header-inner">
            <div class="logo-block"><span class="logo-icon">⬡</span>
                <div><div class="logo-title">VEHICLE AUTH</div><div class="logo-sub">Admin Panel</div></div>
            </div>
            <nav class="header-nav">
                <a href="index.php" class="nav-link">Gate</a>
                <a href="logs.php" class="nav-link">Logs</a>
                <a href="admin.php" class="nav-link active">Admin</a>
            </nav>
        </div>
    </header>
    <main class="gate-main">
        <div class="gate-card" style="max-width:420px">
            <div class="card-header"><div class="status-dot"></div><span class="card-title">ADMIN LOGIN</span></div>
            <?php if ($error): ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>
            <form method="POST" class="verify-form">
                <div class="input-group">
                    <label class="input-label">USERNAME</label>
                    <div class="input-wrapper">
                        <span class="input-icon">👤</span>
                        <input type="text" name="username" class="vehicle-input" placeholder="admin" required>
                    </div>
                </div>
                <div class="input-group">
                    <label class="input-label">PASSWORD</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🔑</span>
                        <input type="password" name="password" class="vehicle-input" placeholder="••••••••" required>
                    </div>
                </div>
                <button type="submit" name="login" class="verify-btn"><span class="btn-text">LOGIN</span><span class="btn-arrow">→</span></button>
            </form>
        </div>
    </main>
</body>
</html>
    <?php
    exit;
}

// ── Handle POST actions ───────────────────────────────────────────────────────
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (isset($_POST['add_vehicle'])) {
        $vno   = strtoupper(trim($_POST['vehicle_no']));
        $owner = trim($_POST['owner_name']);
        $dept  = trim($_POST['department']);
        $vtype = $_POST['vehicle_type'];
        $exp   = $_POST['pass_expiry'];
        $stat  = 'active';

        $stmt = $conn->prepare("INSERT INTO vehicles (vehicle_no, owner_name, department, vehicle_type, pass_expiry, status) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param('ssssss', $vno, $owner, $dept, $vtype, $exp, $stat);
        if ($stmt->execute()) { $success = "Vehicle $vno added successfully!"; }
        else { $error = "Error: " . $conn->error; }
        $stmt->close();
    }

    if (isset($_POST['update_vehicle'])) {
        $id    = (int)$_POST['id'];
        $owner = trim($_POST['owner_name']);
        $dept  = trim($_POST['department']);
        $vtype = $_POST['vehicle_type'];
        $exp   = $_POST['pass_expiry'];
        $stat  = $_POST['status'];

        $stmt = $conn->prepare("UPDATE vehicles SET owner_name=?, department=?, vehicle_type=?, pass_expiry=?, status=? WHERE id=?");
        $stmt->bind_param('sssssi', $owner, $dept, $vtype, $exp, $stat, $id);
        if ($stmt->execute()) { $success = "Vehicle updated successfully!"; }
        else { $error = "Error: " . $conn->error; }
        $stmt->close();
        $action = 'dashboard';
    }

    if (isset($_POST['deactivate'])) {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE vehicles SET status='inactive' WHERE id=$id");
        $success = "Vehicle deactivated.";
    }

    if (isset($_POST['activate'])) {
        $id = (int)$_POST['id'];
        $conn->query("UPDATE vehicles SET status='active' WHERE id=$id");
        $success = "Vehicle activated.";
    }
}

// ── Fetch data for edit ───────────────────────────────────────────────────────
$edit_row = null;
if ($action === 'edit' && isset($_GET['id'])) {
    $id   = (int)$_GET['id'];
    $r    = $conn->query("SELECT * FROM vehicles WHERE id=$id");
    $edit_row = $r->fetch_assoc();
}

// ── Fetch all vehicles ────────────────────────────────────────────────────────
$vehicles = $conn->query("SELECT * FROM vehicles ORDER BY created_at DESC");
$today    = date('Y-m-d');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel — Vehicle Auth</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Share+Tech+Mono&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="gate-body admin-body">
    <div class="grid-bg"></div>

    <header class="site-header">
        <div class="header-inner">
            <div class="logo-block"><span class="logo-icon">⬡</span>
                <div><div class="logo-title">VEHICLE AUTH</div><div class="logo-sub">Admin Panel</div></div>
            </div>
            <nav class="header-nav">
                <a href="index.php" class="nav-link">Gate</a>
                <a href="logs.php" class="nav-link">Logs</a>
                <a href="admin.php" class="nav-link active">Admin</a>
                <a href="admin.php?action=logout" class="nav-link nav-logout">Logout</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">
        <?php if ($success): ?><div class="alert alert-success"><?= $success ?></div><?php endif; ?>
        <?php if ($error):   ?><div class="alert alert-error"><?= $error ?></div><?php endif; ?>

        <!-- ── Add / Edit Vehicle Form ── -->
        <div class="admin-card">
            <div class="card-header">
                <div class="status-dot pulse"></div>
                <span class="card-title"><?= $edit_row ? 'EDIT VEHICLE' : 'ADD VEHICLE' ?></span>
            </div>

            <form method="POST" class="admin-form">
                <?php if ($edit_row): ?>
                    <input type="hidden" name="id" value="<?= $edit_row['id'] ?>">
                <?php endif; ?>

                <div class="form-grid">
                    <?php if (!$edit_row): ?>
                    <div class="input-group">
                        <label class="input-label">VEHICLE NUMBER</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🚗</span>
                            <input type="text" name="vehicle_no" class="vehicle-input" placeholder="MH12AB1234" required maxlength="20">
                        </div>
                    </div>
                    <?php endif; ?>

                    <div class="input-group">
                        <label class="input-label">OWNER NAME</label>
                        <div class="input-wrapper">
                            <span class="input-icon">👤</span>
                            <input type="text" name="owner_name" class="vehicle-input" placeholder="Full name" required value="<?= htmlspecialchars($edit_row['owner_name'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">DEPARTMENT</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🏢</span>
                            <input type="text" name="department" class="vehicle-input" placeholder="e.g. CSE / Staff" required value="<?= htmlspecialchars($edit_row['department'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">VEHICLE TYPE</label>
                        <div class="input-wrapper">
                            <span class="input-icon">🔧</span>
                            <select name="vehicle_type" class="vehicle-input vehicle-select">
                                <?php foreach (['Car','Bike','Scooter','Truck','Other'] as $t): ?>
                                <option value="<?= $t ?>" <?= ($edit_row['vehicle_type'] ?? '') === $t ? 'selected' : '' ?>><?= $t ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="input-group">
                        <label class="input-label">PASS EXPIRY DATE</label>
                        <div class="input-wrapper">
                            <span class="input-icon">📅</span>
                            <input type="date" name="pass_expiry" class="vehicle-input" required value="<?= htmlspecialchars($edit_row['pass_expiry'] ?? '') ?>">
                        </div>
                    </div>

                    <?php if ($edit_row): ?>
                    <div class="input-group">
                        <label class="input-label">STATUS</label>
                        <div class="input-wrapper">
                            <span class="input-icon">⚡</span>
                            <select name="status" class="vehicle-input vehicle-select">
                                <option value="active"   <?= $edit_row['status'] === 'active'   ? 'selected' : '' ?>>Active</option>
                                <option value="inactive" <?= $edit_row['status'] === 'inactive' ? 'selected' : '' ?>>Inactive</option>
                            </select>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>

                <?php if ($edit_row): ?>
                    <button type="submit" name="update_vehicle" class="verify-btn"><span class="btn-text">UPDATE VEHICLE</span><span class="btn-arrow">→</span></button>
                    <a href="admin.php" class="cancel-link">Cancel</a>
                <?php else: ?>
                    <button type="submit" name="add_vehicle" class="verify-btn"><span class="btn-text">ADD VEHICLE</span><span class="btn-arrow">→</span></button>
                <?php endif; ?>
            </form>
        </div>

        <!-- ── Vehicle List ── -->
        <div class="admin-card">
            <div class="card-header">
                <div class="status-dot"></div>
                <span class="card-title">REGISTERED VEHICLES</span>
            </div>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Vehicle No</th>
                            <th>Owner</th>
                            <th>Department</th>
                            <th>Type</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($vehicles->num_rows === 0): ?>
                            <tr><td colspan="7" class="empty-row">No vehicles registered yet.</td></tr>
                        <?php else: ?>
                        <?php while ($v = $vehicles->fetch_assoc()):
                            $expired = $v['pass_expiry'] < $today;
                            $tag = $v['status'] === 'inactive' ? 'inactive' : ($expired ? 'expired' : 'active');
                        ?>
                        <tr>
                            <td class="mono"><?= htmlspecialchars($v['vehicle_no']) ?></td>
                            <td><?= htmlspecialchars($v['owner_name']) ?></td>
                            <td><?= htmlspecialchars($v['department']) ?></td>
                            <td><?= htmlspecialchars($v['vehicle_type']) ?></td>
                            <td class="mono <?= $expired ? 'text-danger' : '' ?>"><?= htmlspecialchars($v['pass_expiry']) ?></td>
                            <td><span class="badge badge-<?= $tag ?>"><?= strtoupper($tag) ?></span></td>
                            <td class="action-cell">
                                <a href="admin.php?action=edit&id=<?= $v['id'] ?>" class="btn-sm btn-edit">Edit</a>
                                <form method="POST" style="display:inline">
                                    <input type="hidden" name="id" value="<?= $v['id'] ?>">
                                    <?php if ($v['status'] === 'active'): ?>
                                        <button type="submit" name="deactivate" class="btn-sm btn-danger" onclick="return confirm('Deactivate this vehicle?')">Deactivate</button>
                                    <?php else: ?>
                                        <button type="submit" name="activate" class="btn-sm btn-success">Activate</button>
                                    <?php endif; ?>
                                </form>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        // Auto uppercase vehicle number input
        const vInput = document.querySelector('input[name="vehicle_no"]');
        if (vInput) {
            vInput.addEventListener('input', function() {
                const pos = this.selectionStart;
                this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
                this.setSelectionRange(pos, pos);
            });
        }
    </script>
</body>
</html>