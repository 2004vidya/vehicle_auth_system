<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_POST['vehicle_no'])) {
    header('Location: index.php');
    exit;
}

$vehicle_no = strtoupper(trim($_POST['vehicle_no']));
$vehicle_no = preg_replace('/[^A-Z0-9]/', '', $vehicle_no);

if (empty($vehicle_no)) {
    header('Location: index.php?result=unauthorized&vno=INVALID');
    exit;
}

// Look up vehicle
$stmt = $conn->prepare("SELECT * FROM vehicles WHERE vehicle_no = ?");
$stmt->bind_param('s', $vehicle_no);
$stmt->execute();
$res  = $stmt->get_result();
$row  = $res->fetch_assoc();
$stmt->close();

$today = date('Y-m-d');

if (!$row) {
    // Not found → log & redirect
    $log = $conn->prepare("INSERT INTO entry_logs (vehicle_no, result) VALUES (?, 'unauthorized')");
    $log->bind_param('s', $vehicle_no);
    $log->execute();
    $log->close();

    header("Location: index.php?result=unauthorized&vno=" . urlencode($vehicle_no));
    exit;
}

// Found → check pass status
if ($row['status'] === 'inactive' || $row['pass_expiry'] < $today) {
    $result = 'expired';
} else {
    $result = 'authorized';
}

// Log the attempt
$log = $conn->prepare("INSERT INTO entry_logs (vehicle_no, result) VALUES (?, ?)");
$log->bind_param('ss', $vehicle_no, $result);
$log->execute();
$log->close();

$conn->close();

// Pass safe data back to index via base64 (no session needed)
$data = base64_encode(json_encode([
    'owner_name'   => $row['owner_name'],
    'department'   => $row['department'],
    'vehicle_type' => $row['vehicle_type'],
    'vehicle_no'   => $row['vehicle_no'],
    'pass_expiry'  => $row['pass_expiry'],
]));

header("Location: index.php?result=$result&vno=" . urlencode($vehicle_no) . "&data=" . urlencode($data));
exit;
?>