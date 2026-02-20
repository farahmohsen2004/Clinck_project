<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header("Location: services.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM services WHERE id = :id LIMIT 1");
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) {
    header("Location: services.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Service Details</title>

    <?php require "../../../layouts/styles.php"; ?>
</head>

<body id="page-top">
<div id="wrapper">

    <?php include "../../../main-sidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php require "../../../layouts/header.php"; ?>

            <div class="container-fluid">
<h3 class="mb-4">Service Details</h3>

<div class="card shadow mb-4">
    <div class="card-body">
        <p><b>ID:</b> <?= $service['id']; ?></p>
        <p><b>Name:</b> <?= htmlspecialchars($service['name']); ?></p>
        <p><b>Description:</b> <?= nl2br(htmlspecialchars($service['description'])); ?></p>
        <p><b>Price:</b> <?= htmlspecialchars($service['price']); ?></p>
        <p><b>Created At:</b> <?= htmlspecialchars($service['created_at']); ?></p>

        <a href="services.php" class="btn btn-secondary mt-2">Back</a>
        <a href="editService.php?id=<?= $service['id']; ?>" class="btn btn-success mt-2">Edit</a>
    </div>
</div>

</div>
</div>

<?php require "../../../layouts/footer.php"; ?>
    </div>
</div>

<?php require "../../../layouts/scripts.php"; ?>
</body>
</html>
