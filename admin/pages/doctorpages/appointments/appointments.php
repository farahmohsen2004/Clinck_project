<?php
session_start();


if (!isset($_SESSION['doctor_id'])) {
header("Location: /clink/admin/login.php");
exit;
}

require_once __DIR__ . "/../../../connectiondb.php"; 

$doctor_id = (int)$_SESSION['doctor_id'];

$docStmt = $conn->prepare("
SELECT d.id, d.name AS doctor_name, dep.name AS specialization
FROM doctors d
LEFT JOIN departments dep ON dep.id = d.dept_id
WHERE d.id = :id
LIMIT 1
");
$docStmt->execute([':id' => $doctor_id]);
$doctor = $docStmt->fetch();

$doctorName = $doctor['doctor_name'] ?? "Doctor";
$specialization = $doctor['specialization'] ?? "—";

$stmt = $conn->prepare("
SELECT id, appointment_date, appointment_time, status
FROM appointments
WHERE doctor_id = :doctor_id
ORDER BY appointment_date DESC, appointment_time DESC
");
$stmt->execute([':doctor_id' => $doctor_id]);
$rows = $stmt->fetchAll();

define("BASE_PATH", __DIR__ . "/../../../"); 
require BASE_PATH . "layouts/styles.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Appointments</title>
</head>

<body id="page-top">

<div id="wrapper">
<?php include BASE_PATH . "doctorsidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">
<?php include BASE_PATH . "layouts/header.php"; ?>

<div class="container-fluid">

<div class="d-flex align-items-center justify-content-between mb-3">
<div>
<h1 class="h3 mb-1 text-gray-800">Appointments</h1>
<div class="text-muted">
<strong>Doctor:</strong> <?php echo htmlspecialchars($doctorName); ?>
&nbsp; | &nbsp;
<strong>Department:</strong> <?php echo htmlspecialchars($specialization); ?>
</div>
</div>

<a class="btn btn-primary" href="add.php">+ Add Appointment Slot</a>
</div>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'added'): ?>
<div class="alert alert-success">Appointment slot added successfully ✅</div>
<?php endif; ?>

<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
<div class="alert alert-success">Appointment slot deleted ✅</div>
<?php endif; ?>

<div class="card shadow mb-4">
<div class="card-body">

<?php if (!$rows): ?>
<div class="alert alert-info">No appointment slots yet.</div>
<?php else: ?>
<div class="table-responsive">
<table class="table table-bordered">
<thead>
<tr>
<th>#</th>
<th>Date</th>
<th>Time</th>
<th>Status</th>
<th style="width:120px;">Action</th>
</tr>
</thead>
<tbody>
<?php foreach ($rows as $i => $r): ?>
<tr>
    <td><?php echo $i + 1; ?></td>
    <td><?php echo htmlspecialchars($r['appointment_date']); ?></td>
    <td><?php echo htmlspecialchars($r['appointment_time']); ?></td>
    <td><?php echo htmlspecialchars($r['status']); ?></td>
    <td>
        <a class="btn btn-danger btn-sm"
            href="delete.php?id=<?php echo (int)$r['id']; ?>"
            onclick="return confirm('Delete this slot?');">
            Delete
        </a>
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

<?php include BASE_PATH . "layouts/footer.php"; ?>
</div>
</div>

<?php require BASE_PATH . "layouts/scripts.php"; ?>
</body>
</html>
