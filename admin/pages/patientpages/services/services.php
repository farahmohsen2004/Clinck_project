<?php
require_once __DIR__ . "/../../../patient_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";



define("BASE_PATH", realpath(__DIR__ . "/../../../") . DIRECTORY_SEPARATOR);

// get services
$stmt = $conn->prepare("SELECT id, name, description, price, created_at FROM services ORDER BY id DESC");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Services</title>

<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">
<div id="wrapper">


<?php include BASE_PATH . "patientsidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

    <?php require BASE_PATH . "layouts/header.php"; ?>

    <div class="container-fluid">
        <h3 class="mb-3">Services</h3>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Description</th>
                                <th>Price</th>
                                <th>Created</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php if (!empty($services)): ?>
                            <?php foreach ($services as $i => $s): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= htmlspecialchars($s['name']) ?></td>
                                    <td><?= htmlspecialchars($s['description'] ?? '') ?></td>
                                    <td><?= htmlspecialchars($s['price']) ?></td>
                                    <td><?= htmlspecialchars($s['created_at'] ?? '') ?></td>
                                    <td>
                                        <a class="btn btn-sm btn-primary"
                                            href="show.php?id=<?= (int)$s['id'] ?>">
                                            View
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr><td colspan="6">No services found.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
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
