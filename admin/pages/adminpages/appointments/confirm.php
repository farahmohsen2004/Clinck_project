<?php
session_start();
require_once __DIR__ . "/../../../connectiondb.php";


if (!isset($_SESSION['auth']) || $_SESSION['auth'] != 1) {
    die("Access denied");
}

$action = $_GET['action'] ?? '';
$appointment_id = isset($_GET['appointment_id']) ? (int)$_GET['appointment_id'] : 0;

if ($appointment_id <= 0 || !in_array($action, ['confirm','cancel'])) {
    die("Invalid request.");
}

$new_status = ($action === 'confirm') ? 'confirmed' : 'cancelled';


$stmt = $conn->prepare("
    SELECT patient_id, appointment_date, appointment_time, status
    FROM appointments
    WHERE id = ?
");

$stmt->execute([$appointment_id]);
$row = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$row) {
    die("Appointment not found.");
}

$patient_id = $row['patient_id'];
$date       = $row['appointment_date'];
$time       = $row['appointment_time'];


$update = $conn->prepare("
    UPDATE appointments
    SET status = ?
    WHERE id = ?
");

$update->execute([$new_status, $appointment_id]);


$title = "Appointment Update";
$body  = "Your appointment on $date at $time has been $new_status.";

$insert = $conn->prepare("
    INSERT INTO notifications 
    (user_type, user_id, title, body, is_read, created_at)
    VALUES ('patient', ?, ?, ?, 0, NOW())
");

$insert->execute([$patient_id, $title, $body]);

header("Location: appointments.php");
exit;

