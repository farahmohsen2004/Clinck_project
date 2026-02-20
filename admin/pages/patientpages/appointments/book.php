<?php
session_start();
require_once __DIR__ . "/../../../connectiondb.php";

if (!isset($_SESSION['patient_id'])) {
    header("Location: /clink/admin/login.php");
    exit();
}

$patient_id = (int) $_SESSION['patient_id'];

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: appointments.php");
    exit();
}

$appointment_id = (int) $_GET['id'];

$stmt = $conn->prepare("
    UPDATE appointments
    SET patient_id = ?, status = 'booked'
    WHERE id = ?
      AND status = 'pending'
      AND (patient_id IS NULL OR patient_id = 0)
");
$stmt->execute([$patient_id, $appointment_id]);


if ($stmt->rowCount() === 0) {
    header("Location: appointments.php?msg=notavailable");
    exit();
}

header("Location: appointments.php?msg=booked");
exit();


