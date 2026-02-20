<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: patients.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header("Location: patients.php");
    exit;
}

include __DIR__ . "/../../../layouts/styles.php";
include __DIR__ . "/../../../layouts/header.php";
?>

<div class="container mt-4">
    <h2>Patient Details</h2>

    <div class="card p-4">

        <p><strong>ID:</strong> <?= $patient['id']; ?></p>

        <p><strong>Name:</strong> 
            <?= htmlspecialchars($patient['name']); ?>
        </p>

        <p><strong>Email:</strong> 
            <?= htmlspecialchars($patient['email']); ?>
        </p>

        <p><strong>Phone:</strong> 
            <?= htmlspecialchars($patient['phone']); ?>
        </p>

        <p><strong>Age:</strong> 
            <?= htmlspecialchars($patient['age']); ?>
        </p>

        <p><strong>Address:</strong> 
            <?= htmlspecialchars($patient['address']); ?>
        </p>

       
        <a href="patients.php" class="btn btn-secondary">
            ← Back to Patients
        </a>

    </div>
</div>

<?php
include __DIR__ . "/../../../layouts/scripts.php";
include __DIR__ . "/../../../layouts/footer.php";
?>
