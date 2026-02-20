<?php
require_once __DIR__ . "/../../../patient_guard.php";
    require_once __DIR__ . "/../../../connectiondb.php";

define("BASE_PATH", realpath(__DIR__ . "/../../../") . DIRECTORY_SEPARATOR);

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: services.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM services WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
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
    <?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">
<div id="wrapper">

    <?php include BASE_PATH . "patientsidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php require BASE_PATH . "layouts/header.php"; ?>

            <div class="container-fluid">
                <h3 class="mb-3">Service Details</h3>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <p><b>Name:</b> <?= htmlspecialchars($service['name']) ?></p>
                        <p><b>Description:</b> <?= htmlspecialchars($service['description'] ?? '') ?></p>
                        <p><b>Price:</b> <?= htmlspecialchars($service['price']) ?></p>
                        <p><b>Created:</b> <?= htmlspecialchars($service['created_at'] ?? '') ?></p>

                        <a href="services.php" class="btn btn-secondary">Back</a>
                    </div>
                </div>

            </div>
        </div>

        <?php require BASE_PATH . "layouts/footer.php"; ?>
    </div>
</div>

<?php require BASE_PATH . "layouts/scripts.php"; ?>
</body>
</html>
