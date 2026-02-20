<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("Location: services.php"); exit; }

/* get service */
$stmt = $conn->prepare("SELECT * FROM services WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$service = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$service) { header("Location: services.php"); exit; }

/* update */
$error = '';
if (isset($_POST['update'])) {
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = (float)($_POST['price'] ?? 0);

if ($name === '') {
$error = "Name is required.";
} else {
$stmt = $conn->prepare("UPDATE services 
SET name = :name, description = :description, price = :price 
WHERE id = :id");
$stmt->bindParam(':name', $name);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':price', $price);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header("Location: services.php");
exit;
}
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Edit Service</title>

<?php require __DIR__ . "/../../../layouts/styles.php"; ?>
</head>

<body id="page-top">
<div id="wrapper">

<?php include __DIR__ . "/../../../main-sidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php require __DIR__ . "/../../../layouts/header.php"; ?>

<div class="container-fluid">
<h3 class="mb-3">Edit Service</h3>

<?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
<?php endif; ?>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Name</label>
                <input class="form-control" name="name"
                        value="<?= htmlspecialchars($service['name']); ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3"><?= htmlspecialchars($service['description'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Price</label>
                <input class="form-control" type="number" step="0.01" name="price"
                        value="<?= htmlspecialchars($service['price']); ?>">
            </div>

            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="services.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>

</div>
</div>

<?php require __DIR__ . "/../../../layouts/footer.php"; ?>
</div>
</div>

<?php require __DIR__ . "/../../../layouts/scripts.php"; ?>
</body>
</html>
