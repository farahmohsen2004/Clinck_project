<?php
require_once __DIR__ . "/../../../connectiondb.php";

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];

    $sql_delete = $conn->prepare("DELETE FROM doctors WHERE id = :id");
    $sql_delete->bindParam(":id", $id, PDO::PARAM_INT);
    $sql_delete->execute();

    header('location:doctors.php');
    exit;
}
