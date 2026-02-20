<?php
session_start();

if (!isset($_SESSION['doctor_id'])) {
    header("Location: /clink/admin/login.php");
    exit;
}

require_once __DIR__ . "/../../../connectiondb.php";

$id = $_GET['id'] ?? 0;

if ($id > 0) {
    $stmt = $conn->prepare("DELETE FROM appointments WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: appointments.php");
exit;
