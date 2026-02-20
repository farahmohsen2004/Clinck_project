<?php
require_once __DIR__ . "/../../../connectiondb.php";
require_once __DIR__ . "/../../../admin_guard.php";


$ADMIN_PATH = dirname(__DIR__, 3);

$sql = "
SELECT
a.id,
a.patient_id,
a.doctor_id,
a.appointment_date,
a.appointment_time,
a.status,
p.name AS patient_name,
d.name AS doctor_name
FROM appointments a
LEFT JOIN patients p ON p.id = a.patient_id
LEFT JOIN doctors d ON d.id = a.doctor_id
ORDER BY a.id DESC
";

$stmt = $conn->prepare($sql);
$stmt->execute();
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

function badgeClass($status)
{
$s = strtolower(trim($status));
if ($s === 'booked') return 'warning';
if ($s === 'pending') return 'info';
if ($s === 'confirmed') return 'success';
if ($s === 'cancelled' || $s === 'canceled') return 'danger';
return 'secondary';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<title>Admin - Appointments</title>

<link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
<link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

<!-- Sidebar -->
<?php
if (file_exists($ADMIN_PATH . "/sidebar.php")) {
    include $ADMIN_PATH . "/sidebar.php";
} elseif (file_exists($ADMIN_PATH . "/layouts/sidebar.php")) {
    include $ADMIN_PATH . "/layouts/sidebar.php";
}
?>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        <!--  Topbar -->
        <?php
        if (file_exists($ADMIN_PATH . "/topbar.php")) {
            include $ADMIN_PATH . "/topbar.php";
        } elseif (file_exists($ADMIN_PATH . "/layouts/topbar.php")) {
            include $ADMIN_PATH . "/layouts/topbar.php";
        }
        ?>

<div class="container-fluid">

<div class="d-sm-flex align-items-center justify-content-between mb-3">
<h1 class="h3 mb-0 text-gray-800">Appointments (Admin)</h1>
</div>

<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">All Appointments</h6>
</div>

<div class="card-body">
<?php if (!$rows): ?>
<div class="alert alert-info mb-0">No appointments found.</div>
<?php else: ?>

<div class="table-responsive">
<table class="table table-bordered">
<thead class="bg-primary text-white">
<tr>
    <th>ID</th>
    <th>Patient</th>
    <th>Doctor</th>
    <th>Date</th>
    <th>Time</th>
    <th>Status</th>
    <th>Action (Admin)</th>
</tr>
</thead>

<tbody>
<?php foreach ($rows as $r): ?>
    <?php
    $id = (int)$r['id'];
    $status = (string)$r['status'];
    ?>
<tr>
    <td class="font-weight-bold">#<?= $id ?></td>
<td>
<?= htmlspecialchars($r['patient_name'] ?? '—') ?>
(<?= (int)$r['patient_id'] ?>)
</td>

<td>
<?= htmlspecialchars($r['doctor_name'] ?? '—') ?>
    (<?= (int)$r['doctor_id'] ?>)
</td>

<td><?= htmlspecialchars($r['appointment_date'] ?? '') ?></td>
<td><?= htmlspecialchars($r['appointment_time'] ?? '') ?></td>

<td>
<span class="badge badge-<?= badgeClass($status) ?>">
<?= htmlspecialchars($status) ?>
</span>
</td>

<td>
<?php if (in_array(strtolower($status), ['booked', 'pending'], true)): ?>
<a class="btn btn-success btn-sm"
href="/clink/admin/pages/adminpages/appointments/confirm.php?action=confirm&appointment_id=<?= $id ?>"
onclick="return confirm('Confirm this appointment?');">
<i class="fas fa-check"></i> Confirm
</a>

<a class="btn btn-danger btn-sm" href="/clink/admin/pages/adminpages/appointments/confirm.php?action=cancel&appointment_id=<?= $id ?>"
onclick="return confirm('Cancel this appointment?');">
<i class="fas fa-times"></i> Cancel
</a>
<?php else: ?>
<span class="text-muted">No Action</span>
<?php endif; ?>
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

<!-- Footer -->
    <?php
    if (file_exists($ADMIN_PATH . "/footer.php")) {
        include $ADMIN_PATH . "/footer.php";
    } elseif (file_exists($ADMIN_PATH . "/layouts/footer.php")) {
        include $ADMIN_PATH . "/layouts/footer.php";
    }
    ?>

</div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>

</body>

</html>