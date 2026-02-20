<?php
require_once "../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';

if ($slug === '') {
header("Location: departments.php");
exit;
}

$stmt = $conn->prepare("SELECT * FROM departments WHERE slug = :slug LIMIT 1");
$stmt->bindParam(":slug", $slug, PDO::PARAM_STR);
$stmt->execute();
$dept = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dept) {
header("Location: departments.php");
exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Department Details</title>
<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

<?php include(BASE_PATH . 'main-sidebar.php'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

    <?php require BASE_PATH . "layouts/header.php"; ?>

    <div class="container-fluid">

        <h1 class="h3 mb-4 text-gray-800">Department Details</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">
                    <?= htmlspecialchars($dept['name']); ?>
                </h6>
            </div>

            <div class="card-body">
                <p><strong>ID:</strong> <?= (int)$dept['id']; ?></p>
                <p><strong>Slug:</strong> <?= htmlspecialchars($dept['slug']); ?></p>
                <p><strong>Description:</strong></p>
                <p><?= nl2br(htmlspecialchars($dept['description'])); ?></p>
                <p><strong>Created At:</strong> <?= htmlspecialchars($dept['created_at']); ?></p>

                <hr>

                <a href="departments.php" class="btn btn-secondary btn-sm">← Back</a>
                <a href="editDept.php?id=<?= (int)$dept['id']; ?>" class="btn btn-success btn-sm">Edit</a>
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
