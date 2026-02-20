<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['doctor_id'])) {
    header("Location: /clink/admin/login.php");
    exit;
}
