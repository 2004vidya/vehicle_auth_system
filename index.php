<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gate Verification — Vehicle Auth System</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
</head>
<body class="gate-body">

    <!-- Animated grid background -->
    <div class="grid-bg"></div>
    <div class="scan-line"></div>

    <header class="site-header">
        <div class="header-inner">
            <div class="logo-block">
                <span class="logo-icon">⬡</span>
                <div>
                    <div class="logo-title">VEHICLE AUTH</div>
                    <div class="logo-sub">Gate Security System</div>
                </div>
            </div>
            <nav class="header-nav">
                <a href="index.php" class="nav-link active">Gate</a>
                <a href="logs.php" class="nav-link">Logs</a>
                <a href="admin.php" class="nav-link">Admin</a>
            </nav>
        </div>
    </header>

    <main class="gate-main">
        <div class="gate-card">

            <div class="card-header">
                <div class="status-dot pulse"></div>
                <span class="card-title">GATE TERMINAL</span>
                <span class="timestamp" id="clock"></span>
            </div>

            <form class="verify-form" action="verify.php" method="POST" id="verifyForm">
                <div class="input-group">
                    <label class="input-label">VEHICLE NUMBER</label>
                    <div class="input-wrapper">
                        <span class="input-icon">🚗</span>
                        <input
                            type="text"
                            name="vehicle_no"
                            id="vehicleInput"
                            class="vehicle-input"
                            placeholder="e.g. MH12AB1234"
                            maxlength="20"
                            autocomplete="off"
                            required
                        >
                        <span class="input-cursor"></span>
                    </div>
                </div>
                <button type="submit" class="verify-btn">
                    <span class="btn-text">VERIFY ACCESS</span>
                    <span class="btn-arrow">→</span>
                </button>
            </form>

            <?php
            // Show result if redirected back from verify.php
            if (isset($_GET['result'])) {
                $result  = $_GET['result'];   // authorized | unauthorized | expired
                $vno     = htmlspecialchars($_GET['vno'] ?? '');

                if ($result === 'authorized' && isset($_GET['data'])) {
                    $data = json_decode(base64_decode($_GET['data']), true);
                    echo '<div class="result-card result-authorized">';
                    echo '  <div class="result-badge badge-authorized">✓ AUTHORIZED</div>';
                    echo '  <div class="result-grid">';
                    echo '    <div class="result-item"><span class="ri-label">OWNER</span><span class="ri-value">' . htmlspecialchars($data['owner_name']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">DEPARTMENT</span><span class="ri-value">' . htmlspecialchars($data['department']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">VEHICLE TYPE</span><span class="ri-value">' . htmlspecialchars($data['vehicle_type']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">VEHICLE NO</span><span class="ri-value">' . htmlspecialchars($data['vehicle_no']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">PASS EXPIRY</span><span class="ri-value">' . htmlspecialchars($data['pass_expiry']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">STATUS</span><span class="ri-value">Active Pass</span></div>';
                    echo '  </div>';
                    echo '</div>';
                } elseif ($result === 'expired' && isset($_GET['data'])) {
                    $data = json_decode(base64_decode($_GET['data']), true);
                    echo '<div class="result-card result-expired">';
                    echo '  <div class="result-badge badge-expired">⚠ PASS EXPIRED</div>';
                    echo '  <div class="result-grid">';
                    echo '    <div class="result-item"><span class="ri-label">OWNER</span><span class="ri-value">' . htmlspecialchars($data['owner_name']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">DEPARTMENT</span><span class="ri-value">' . htmlspecialchars($data['department']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">VEHICLE TYPE</span><span class="ri-value">' . htmlspecialchars($data['vehicle_type']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">VEHICLE NO</span><span class="ri-value">' . htmlspecialchars($data['vehicle_no']) . '</span></div>';
                    echo '    <div class="result-item"><span class="ri-label">EXPIRED ON</span><span class="ri-value ri-danger">' . htmlspecialchars($data['pass_expiry']) . '</span></div>';
                    echo '  </div>';
                    echo '</div>';
                } else {
                    echo '<div class="result-card result-unauthorized">';
                    echo '  <div class="result-badge badge-unauthorized">✗ UNAUTHORIZED</div>';
                    echo '  <p class="result-msg">Vehicle <strong>' . $vno . '</strong> is not registered in the system.</p>';
                    echo '</div>';
                }
            }
            ?>

        </div>

        <!-- Quick stats strip -->
        <div class="stats-strip">
            <div class="stat-item">
                <span class="stat-icon">📋</span>
                <a href="logs.php" class="stat-label">View Entry Logs</a>
            </div>
            <div class="stat-divider">|</div>
            <div class="stat-item">
                <span class="stat-icon">🔐</span>
                <a href="admin.php" class="stat-label">Admin Panel</a>
            </div>
        </div>
    </main>

    <script>
        // Live clock
        function updateClock() {
            const now = new Date();
            document.getElementById('clock').textContent =
                now.toLocaleDateString('en-IN') + '  ' +
                now.toLocaleTimeString('en-IN', {hour12: false});
        }
        updateClock();
        setInterval(updateClock, 1000);

        // Auto-uppercase vehicle input
        document.getElementById('vehicleInput').addEventListener('input', function() {
            const pos = this.selectionStart;
            this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, '');
            this.setSelectionRange(pos, pos);
        });

        // Animate result card in
        const rc = document.querySelector('.result-card');
        if (rc) { rc.classList.add('animate-in'); }
    </script>
</body>
</html>