<?php
session_start();
require_once __DIR__ . "/../../../connectiondb.php";

if (!isset($_SESSION['patient_id'])) {
    header("Location: /clink/admin/login.php");
    exit();
}

$sql = $conn->prepare("
    SELECT 
        a.id,
        a.appointment_date,
        a.appointment_time,
        a.status,
        d.name AS doctor_name,
        dep.name AS department_name
    FROM appointments a
    JOIN doctors d ON d.id = a.doctor_id
    JOIN departments dep ON dep.id = d.dept_id
    WHERE a.status IN ('pending','available')
      AND (a.patient_id IS NULL OR a.patient_id = 0)
    ORDER BY a.appointment_date DESC, a.appointment_time DESC
");
$sql->execute();
$apps = $sql->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Available Appointments</title>

    <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h3 class="mb-4">Available Appointments</h3>

    <div class="card shadow">
        <div class="card-body">

            <?php if (!$apps): ?>
                <p class="text-muted mb-0">No available appointments right now.</p>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="thead-light">
                            <tr>
                                <th>#</th>
                                <th>Doctor</th>
                                <th>Specialty</th>
                                <th>Date</th>
                                <th>Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach ($apps as $i => $a): ?>
                            <tr>
                                <td><?php echo $i + 1; ?></td>
                                <td><?php echo htmlspecialchars($a['doctor_name']); ?></td>
                                <td><?php echo htmlspecialchars($a['department_name']); ?></td>
                                <td><?php echo htmlspecialchars($a['appointment_date']); ?></td>
                                <td><?php echo htmlspecialchars($a['appointment_time']); ?></td>
                                <td>
                                    <span class="badge badge-<?php echo ($a['status'] === 'booked') ? 'success' : 'warning'; ?>">
                                        <?php echo htmlspecialchars($a['status']); ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="book.php?id=<?php echo (int)$a['id']; ?>" class="btn btn-primary btn-sm">
                                        Book
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>

                    </table>
                </div>
            <?php endif; ?>

            <a href="mybookings.php" class="btn btn-secondary mt-3">
                View My Bookings
            </a>

        </div>
    </div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>

</body>
</html>
