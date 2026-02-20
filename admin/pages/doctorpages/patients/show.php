<?php
require_once __DIR__ . "/../../../doctor_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";
define("BASE_PATH", realpath(__DIR__ . "/../../../") . "/");

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
die("Invalid ID");
}

$stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
$stmt->execute([':id' => $id]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
die("Patient not found");
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<title>Doctor - Patient Details</title>

<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">
<?php require BASE_PATH . "doctorsidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        <?php require BASE_PATH . "layouts/header.php"; ?>

        <div class="container-fluid">

            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Patient Details</h1>
                <a href="patients.php" class="btn btn-secondary btn-sm">Back</a>
            </div>

            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <?php echo htmlspecialchars($patient['name'] ?? 'Patient'); ?>
                    </h6>
                </div>
                <div class="card-body">
                    <p><strong>Email:</strong> <?php echo htmlspecialchars($patient['email'] ?? ''); ?></p>
                    <p><strong>Phone:</strong> <?php echo htmlspecialchars($patient['phone'] ?? ''); ?></p>
                    <p><strong>Age:</strong> <?php echo htmlspecialchars($patient['age'] ?? ''); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($patient['address'] ?? ''); ?></p>
                    <p><strong>Registered At:</strong> <?php echo htmlspecialchars($patient['registerd_at'] ?? ''); ?></p>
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
