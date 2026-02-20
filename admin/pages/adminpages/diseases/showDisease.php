<?php
require_once __DIR__ . "/../../../connectiondb.php";

define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');

$slug = isset($_GET['slug']) ? trim($_GET['slug']) : '';
if ($slug === '') {
    header("Location: diseases.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM diseases WHERE slug = :slug LIMIT 1");
$stmt->bindParam(":slug", $slug, PDO::PARAM_STR);
$stmt->execute();
$disease = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$disease) {
    header("Location: diseases.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>SB Admin 2 - Dashboard</title>

    <?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

    <div id="wrapper">

       
        <?php include(BASE_PATH . 'main-sidebar.php'); ?>
      

        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">

<?php require BASE_PATH . "layouts/header.php"; ?>


<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Disease Details</h1>

<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">
    <?= htmlspecialchars($disease['name']); ?>
</h6>
</div>

<div class="card-body">
<p><strong>ID:</strong> <?= (int)$disease['id']; ?></p>
<p><strong>Slug:</strong> <?= htmlspecialchars($disease['slug']); ?></p>

<hr>

<p><strong>Description:</strong></p>
<p><?= nl2br(htmlspecialchars($disease['description'])); ?></p>

<hr>

<a href="diseases.php" class="btn btn-secondary btn-sm">← Back</a>
?= (int)$disease['id']; ?>" class="btn btn-success btn-sm">Edit</a> -->
</div>
</div>

</div>

</div>

<!-- Footer -->
            <?php require BASE_PATH . "layouts/footer.php"; ?>
            <!-- End of Footer -->

        </div>
    </div>

    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <?php require BASE_PATH . "layouts/scripts.php"; ?>

</body>
</html>
