<?php
session_start();

require_once __DIR__ . "/../../../doctor_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$error = "";
$success = "";


$doctor_id = $_SESSION['doctor_id'] ?? ($_SESSION['doctor']['id'] ?? null);
$doctor_id = (int)$doctor_id;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $date = trim($_POST['appointment_date'] ?? '');
    $time = trim($_POST['appointment_time'] ?? '');

    if (!$doctor_id) {
        $error = "Doctor session not found.";
    } elseif ($date === '' || $time === '') {
        $error = "Date and Time are required.";
    } else {
       
        $check = $conn->prepare("
            SELECT COUNT(*) 
            FROM appointments 
            WHERE doctor_id = ? 
              AND appointment_date = ? 
              AND appointment_time = ?
        ");
        $check->execute([$doctor_id, $date, $time]);
        $exists = (int)$check->fetchColumn();

        if ($exists > 0) {
            $error = "This appointment slot already exists.";
        } else {
          
            $ins = $conn->prepare("
                INSERT INTO appointments (patient_id, doctor_id, appointment_date, appointment_time, problem, status, created_at)
                VALUES (NULL, ?, ?, ?, NULL, 'pending', NOW())
            ");
            $ok = $ins->execute([$doctor_id, $date, $time]);

            if ($ok) {
                $success = "Appointment slot added successfully!";
            } else {
                $error = "Failed to add appointment.";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Appointment Slot</title>

    
    <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
    <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body>

<div class="container py-4">
    <h3 class="mb-4">Add Appointment Slot</h3>

    <div class="card shadow">
        <div class="card-body">

            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="form-group">
                    <label for="appointment_date">Date</label>
                    <input type="date" name="appointment_date" id="appointment_date" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['appointment_date'] ?? ''); ?>" required>
                </div>

                <div class="form-group">
                    <label for="appointment_time">Time</label>
                    <input type="time" name="appointment_time" id="appointment_time" class="form-control"
                           value="<?php echo htmlspecialchars($_POST['appointment_time'] ?? ''); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Save Slot
                </button>

                <a href="appointments.php" class="btn btn-secondary">
                    Back
                </a>
            </form>

        </div>
    </div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>
</body>
</html>
