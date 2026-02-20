<?php
require_once __DIR__ . "/../../../connectiondb.php";
require_once __DIR__ . "/../../../doctor_guard.php";

$doctor_id = (int)($_SESSION['doctor_id'] ?? 0);
if (!$doctor_id) {
    header("Location: /clink/admin/login.php");
    exit;
}

$appointment_id = (int)($_GET['appointment_id'] ?? 0);
if ($appointment_id <= 0) {
    die("Missing appointment_id");
}


$stmt = $conn->prepare("
    SELECT id, doctor_id, patient_id, appointment_date, appointment_time, status
    FROM appointments
    WHERE id = ? AND doctor_id = ?
    LIMIT 1
");
$stmt->execute([$appointment_id, $doctor_id]);
$appt = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$appt) {
    die("Appointment not found or not yours.");
}

if (strtolower($appt['status']) !== 'booked') {
    die("Appointment is not booked.");
}


$stmt = $conn->prepare("
    SELECT id
    FROM therapy_sessions
    WHERE appointment_id = ?
    LIMIT 1
");
$stmt->execute([$appointment_id]);
$existing = $stmt->fetch(PDO::FETCH_ASSOC);

if ($existing) {
    
    header("Location: /clink/admin/pages/doctorpages/sessions/sessions.php?appointment_id=" . $appointment_id);
    exit;
}


$stmt = $conn->prepare("
    INSERT INTO therapy_sessions (doctor_id, patient_id, session_date, session_time, status, appointment_id)
    VALUES (?, ?, ?, ?, 'scheduled', ?)
");
$stmt->execute([
    (int)$appt['doctor_id'],
    (int)$appt['patient_id'],
    $appt['appointment_date'],
    $appt['appointment_time'],
    $appointment_id
]);

header("Location: /clink/admin/pages/doctorpages/sessions/sessions.php?appointment_id=" . $appointment_id);
exit;
