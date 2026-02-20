<?php
    require_once __DIR__ . "/../../../connectiondb.php";
session_start();

$ADMIN_PATH = realpath(__DIR__ . "/../../../"); 
require_once $ADMIN_PATH . "/connectiondb.php";
require_once $ADMIN_PATH . "/doctor_guard.php";

$doctor_id = (int)($_SESSION['doctor_id'] ?? 0);
if (!$doctor_id) {
    header("Location: /clink/admin/login.php");
    exit;
}

$session_id = (int)($_GET['session_id'] ?? 0);
if ($session_id <= 0) {
    die("Invalid session_id");
}

$stmt = $conn->prepare("
    SELECT ts.id, ts.appointment_id, ts.patient_id, ts.session_date, ts.session_time, ts.status,
           p.name AS patient_name
    FROM therapy_sessions ts
    JOIN patients p ON p.id = ts.patient_id
    WHERE ts.id = ? AND ts.doctor_id = ?
    LIMIT 1
");
$stmt->execute([$session_id, $doctor_id]);
$s = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$s) {
    die("Session not found or not yours.");
}

function badgeClass($status) {
    $x = strtolower(trim($status));
    if ($x === 'scheduled') return 'success';
    if ($x === 'pending') return 'warning';
    if ($x === 'cancelled' || $x === 'canceled') return 'danger';
    if ($x === 'booked') return 'primary';
    return 'secondary';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>View Therapy Session</title>
  <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

  <!-- Sidebar -->
  <?php
  if (file_exists($ADMIN_PATH . "/doctorsidebar.php")) include $ADMIN_PATH . "/doctorsidebar.php";
  elseif (file_exists($ADMIN_PATH . "/layouts/doctorsidebar.php")) include $ADMIN_PATH . "/layouts/doctorsidebar.php";
  ?>

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

      <!-- Topbar -->
      <?php
      if (file_exists($ADMIN_PATH . "/topbar.php")) include $ADMIN_PATH . "/topbar.php";
      elseif (file_exists($ADMIN_PATH . "/layouts/topbar.php")) include $ADMIN_PATH . "/layouts/topbar.php";
      ?>

      <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-3">
          <h1 class="h3 mb-0 text-gray-800">View Therapy Session</h1>

          <a href="/clink/admin/pages/doctorpages/appointments/booked.php"
             class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left"></i> Back
          </a>
        </div>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
              Session #<?= (int)$s['id'] ?>
            </h6>
          </div>

          <div class="card-body">
            <p><b>Appointment ID:</b> #<?= (int)$s['appointment_id'] ?></p>
            <p><b>Patient:</b> <?= htmlspecialchars($s['patient_name']) ?> (<?= (int)$s['patient_id'] ?>)</p>
            <p><b>Date:</b> <?= htmlspecialchars($s['session_date']) ?></p>
            <p><b>Time:</b> <?= htmlspecialchars($s['session_time']) ?></p>
            <p><b>Status:</b>
              <span class="badge badge-<?= badgeClass($s['status']) ?>">
                <?= htmlspecialchars($s['status']) ?>
              </span>
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- Footer -->
    <?php
    if (file_exists($ADMIN_PATH . "/footer.php")) include $ADMIN_PATH . "/footer.php";
    elseif (file_exists($ADMIN_PATH . "/layouts/footer.php")) include $ADMIN_PATH . "/layouts/footer.php";
    ?>

  </div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>
</body>
</html>
