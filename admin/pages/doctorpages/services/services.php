<?php
require_once __DIR__ . "/../../../doctor_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";


define("BASE_PATH", realpath(__DIR__ . "/../../../") . DIRECTORY_SEPARATOR);

$stmt = $conn->prepare("SELECT * FROM services ORDER BY id DESC");
$stmt->execute();
$services = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Doctor - Services</title>

    <?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

    <?php include BASE_PATH . "doctorsidebar.php"; ?>

    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">

            <?php require BASE_PATH . "layouts/header.php"; ?>

            <div class="container-fluid">
                <h3 class="mb-3">Services</h3>

                <div class="card shadow-sm">
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Price</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                            <?php foreach ($services as $s): ?>
                                <tr>
                                    <td><?= (int)$s['id']; ?></td>
                                    <td><?= htmlspecialchars($s['name']); ?></td>
                                    <td><?= htmlspecialchars($s['price']); ?></td>
                                    <td>
                                        <a class="btn btn-primary btn-sm"
                                           href="show.php?id=<?= (int)$s['id']; ?>">
                                            Show
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>

                            <?php if (empty($services)): ?>
                                <tr>
                                    <td colspan="4" class="text-center">No services found.</td>
                                </tr>
                            <?php endif; ?>
                            </tbody>
                        </table>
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
