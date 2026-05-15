<?php
require_once 'config.php';

// Filters
$filter_result = $_GET['filter'] ?? 'all';
$search        = trim($_GET['search'] ?? '');

$where = [];
if ($filter_result !== 'all') {
    $safe = $conn->real_escape_string($filter_result);
    $where[] = "result = '$safe'";
}
if ($search !== '') {
    $safe = $conn->real_escape_string($search);
    $where[] = "vehicle_no LIKE '%$safe%'";
}

$where_sql = $where ? 'WHERE ' . implode(' AND ', $where) : '';

$logs       = $conn->query("SELECT * FROM entry_logs $where_sql ORDER BY checked_at DESC LIMIT 200");
$total_auth = $conn->query("SELECT COUNT(*) as c FROM entry_logs WHERE result='authorized'")->fetch_assoc()['c'];
$total_unau = $conn->query("SELECT COUNT(*) as c FROM entry_logs WHERE result='unauthorized'")->fetch_assoc()['c'];
$total_exp  = $conn->query("SELECT COUNT(*) as c FROM entry_logs WHERE result='expired'")->fetch_assoc()['c'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entry Logs — Vehicle Auth</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;600;700&family=Share+Tech+Mono&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="gate-body admin-body">
    <div class="grid-bg"></div>

    <header class="site-header">
        <div class="header-inner">
            <div class="logo-block"><span class="logo-icon">⬡</span>
                <div><div class="logo-title">VEHICLE AUTH</div><div class="logo-sub">Entry Logs</div></div>
            </div>
            <nav class="header-nav">
                <a href="index.php" class="nav-link">Gate</a>
                <a href="logs.php" class="nav-link active">Logs</a>
                <a href="admin.php" class="nav-link">Admin</a>
            </nav>
        </div>
    </header>

    <main class="admin-main">

        <!-- Stats -->
        <div class="stats-row">
            <div class="stat-card stat-green">
                <div class="sc-num"><?= $total_auth ?></div>
                <div class="sc-label">AUTHORIZED</div>
            </div>
            <div class="stat-card stat-red">
                <div class="sc-num"><?= $total_unau ?></div>
                <div class="sc-label">UNAUTHORIZED</div>
            </div>
            <div class="stat-card stat-yellow">
                <div class="sc-num"><?= $total_exp ?></div>
                <div class="sc-label">EXPIRED</div>
            </div>
            <div class="stat-card stat-blue">
                <div class="sc-num"><?= $total_auth + $total_unau + $total_exp ?></div>
                <div class="sc-label">TOTAL ENTRIES</div>
            </div>
        </div>

        <div class="admin-card">
            <div class="card-header">
                <div class="status-dot pulse"></div>
                <span class="card-title">ENTRY LOG — LAST 200 RECORDS</span>
            </div>

            <!-- Filters -->
            <form method="GET" class="filter-bar">
                <div class="input-wrapper" style="flex:1;min-width:180px">
                    <span class="input-icon">🔍</span>
                    <input type="text" name="search" class="vehicle-input" placeholder="Search vehicle no..." value="<?= htmlspecialchars($search) ?>">
                </div>
                <div class="filter-btns">
                    <?php foreach (['all','authorized','unauthorized','expired'] as $f): ?>
                    <button type="submit" name="filter" value="<?= $f ?>"
                        class="filter-btn <?= $filter_result === $f ? 'filter-active' : '' ?>">
                        <?= strtoupper($f) ?>
                    </button>
                    <?php endforeach; ?>
                </div>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Vehicle No</th>
                            <th>Result</th>
                            <th>Date &amp; Time</th>
                            <th>Note</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($logs->num_rows === 0): ?>
                            <tr><td colspan="5" class="empty-row">No log entries found.</td></tr>
                        <?php else: $i = 1; while ($log = $logs->fetch_assoc()): ?>
                        <tr>
                            <td class="mono text-muted"><?= $i++ ?></td>
                            <td class="mono"><?= htmlspecialchars($log['vehicle_no']) ?></td>
                            <td>
                                <span class="badge badge-<?= $log['result'] ?>">
                                    <?php
                                    $icons = ['authorized'=>'✓','unauthorized'=>'✗','expired'=>'⚠'];
                                    echo $icons[$log['result']] . ' ' . strtoupper($log['result']);
                                    ?>
                                </span>
                            </td>
                            <td class="mono"><?= date('d M Y  H:i:s', strtotime($log['checked_at'])) ?></td>
                            <td class="text-muted"><?= htmlspecialchars($log['guard_note'] ?? '—') ?></td>
                        </tr>
                        <?php endwhile; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>