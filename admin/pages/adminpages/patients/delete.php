<?php
    require_once __DIR__ . "/../../../connectiondb.php";

if (isset($_GET['id'])){

    $id = $_GET['id'];
    $sql_delete = $conn->prepare("DELETE FROM patients WHERE id = '$id' ");
    
    $sql_delete->execute();

    header('location:patients.php');
}