<?php
require_once __DIR__ . "/../../../connectiondb.php";
require_once __DIR__ . "/../../../doctor_guard.php";

$doctor_id = (int)($_SESSION['doctor_id'] ?? 0);
if (!$doctor_id) {
    header("Location: /clink/admin/login.php");
    exit;
}


$LAYOUTS = realpath(__DIR__ . "/../../../../layouts");


$sql = "
SELECT
a.id,
a.patient_id,
a.appointment_date,
a.appointment_time,
a.status,
p.name AS patient_name
FROM appointments a
JOIN patients p ON p.id = a.patient_id
WHERE a.doctor_id = ?
AND LOWER(a.status) = 'booked'
ORDER BY a.appointment_date DESC, a.appointment_time DESC
";
$stmt = $conn->prepare($sql);
$stmt->execute([$doctor_id]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$sessionMap = [];
if ($rows) {
    $ids = array_map(fn($r) => (int)$r['id'], $rows);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));

    $sql2 = "SELECT id, appointment_id FROM therapy_sessions WHERE appointment_id IN ($placeholders)";
    $stmt2 = $conn->prepare($sql2);
    $stmt2->execute($ids);
    foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $s) {
        $sessionMap[(int)$s['appointment_id']] = (int)$s['id'];
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booked Appointments</title>

    <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
    <div id="wrapper">

        <?php

        if ($LAYOUTS && file_exists($LAYOUTS . "/header.php")) {
            include $LAYOUTS . "/header.php";
        }
        ?>

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-3">
                        <h1 class="h3 mb-0 text-gray-800">Booked Appointments</h1>

                        <a href="/clink/admin/pages/doctorpages/appointments/appointments.php" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left"></i> Back to Available Appointments
                        </a>
                    </div>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">My Booked List</h6>
                        </div>

                        <div class="card-body">

                            <?php if (!$rows): ?>
                                <div class="alert alert-info mb-0">No booked appointments yet.</div>
                            <?php else: ?>

                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead class="bg-primary text-white">
                                            <tr>
                                                <th>#</th>
                                                <th>Patient</th>
                                                <th>Date</th>
                                                <th>Time</th>
                                                <th>Status</th>
                                                <th style="width:220px;">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                            <?php foreach ($rows as $i => $r): ?>
                                                <?php
                                                $appointment_id = (int)$r['id'];
                                                $hasSession = isset($sessionMap[$appointment_id]);
                                                ?>
                                                <tr>
                                                    <td><?= $i + 1 ?></td>

                                                    <td>
                                                        <?= htmlspecialchars($r['patient_name']) ?>
                                                        (<?= (int)$r['patient_id'] ?>)
                                                    </td>

                                                    <td><?= htmlspecialchars($r['appointment_date']) ?></td>
                                                    <td><?= htmlspecialchars($r['appointment_time']) ?></td>

                                                    <td>
                                                        <span class="badge badge-success">
                                                            <?= htmlspecialchars($r['status']) ?>
                                                        </span>
                                                    </td>

                                                    <td>
                                                        <?php if (!$hasSession): ?>
                                                            <!-- ✅ ما في Session → اعرض Schedule -->
                                                            <a class="btn btn-primary btn-sm"
                                                                href="/clink/admin/pages/doctorpages/sessions/add.php?appointment_id=<?= $appointment_id ?>">
                                                                <i class="fas fa-calendar-plus"></i> Schedule Session
                                                            </a>
                                                        <?php else: ?>
                                                            <!-- ✅ في Session → اعرض View -->
                                                            <a class="btn btn-success btn-sm"
                                                                href="/clink/admin/pages/doctorpages/sessions/sessions.php?appointment_id=<?= $appointment_id ?>">
                                                                <i class="fas fa-eye"></i> View Session
                                                            </a>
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