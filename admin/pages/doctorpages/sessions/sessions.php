<?php
require_once __DIR__ . "/../../../connectiondb.php";
require_once __DIR__ . "/../../../doctor_guard.php";

$doctor_id = (int)($_SESSION['doctor_id'] ?? 0);
if (!$doctor_id) {
header("Location: /clink/admin/login.php");
exit;
}

$appointment_id = (int)($_GET['appointment_id'] ?? 0);

$params = [$doctor_id];
$where  = "";

if ($appointment_id > 0) {
$where = " AND ts.appointment_id = ? ";
$params[] = $appointment_id;
}

$sql = "
SELECT
ts.id AS session_id,
ts.appointment_id,
ts.session_date,
ts.session_time,
ts.status,
p.name AS patient_name,
ts.patient_id
FROM therapy_sessions ts
JOIN patients p ON p.id = ts.patient_id
WHERE ts.doctor_id = ?
$where
ORDER BY ts.session_date DESC, ts.session_time DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

function badgeClass($status) {
$s = strtolower(trim($status));
if ($s === 'scheduled') return 'success';
if ($s === 'pending') return 'warning';
if ($s === 'completed') return 'primary';
if ($s === 'cancelled' || $s === 'canceled') return 'danger';
return 'secondary';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Therapy Sessions</title>
<link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
<link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

<?php

$LAYOUTS = realpath(__DIR__ . "/../../../../layouts");

if ($LAYOUTS && file_exists($LAYOUTS . "/header.php")) {
include $LAYOUTS . "/header.php";
}
?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php
if ($LAYOUTS && file_exists($LAYOUTS . "/scripts.php")) {

}
?>

<div class="container-fluid">

<div class="d-sm-flex align-items-center justify-content-between mb-3">
<h1 class="h3 mb-0 text-gray-800">My Therapy Sessions</h1>

<a href="/clink/admin/pages/doctorpages/appointments/booked.php" class="btn btn-secondary btn-sm">
    <i class="fas fa-arrow-left"></i> Back to Booked
</a>
</div>

<div class="card shadow mb-4">
<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">
        Sessions <?= $appointment_id ? "(For Appointment #$appointment_id)" : "" ?>
    </h6>
</div>

<div class="card-body">
    <?php if (!$rows): ?>
        <div class="alert alert-info mb-0">No sessions yet.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="bg-primary text-white">
                <tr>
                    <th>Appointment ID</th>
                    <th>Session ID</th>
                    <th>Patient</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Status</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rows as $r): ?>
                    <tr>
                        <td class="font-weight-bold">#<?= (int)$r['appointment_id'] ?></td>
                        <td>#<?= (int)$r['session_id'] ?></td>
                        <td><?= htmlspecialchars($r['patient_name']) ?> (<?= (int)$r['patient_id'] ?>)</td>
                        <td><?= htmlspecialchars($r['session_date']) ?></td>
                        <td><?= htmlspecialchars($r['session_time']) ?></td>
                        <td>
                            <span class="badge badge-<?= badgeClass($r['status']) ?>">
                                <?= htmlspecialchars($r['status']) ?>
                            </span>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
</div>

</div>
</div>

<?php
if ($LAYOUTS && file_exists($LAYOUTS . "/footer.php")) {
include $LAYOUTS . "/footer.php";
}
?>

</div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>
</body>
</html>
