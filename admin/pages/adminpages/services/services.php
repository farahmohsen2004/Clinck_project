<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$message = "";
$type = ""; 

if (isset($_POST['save'])) {

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = trim($_POST['price'] ?? '');
$created_at = date("Y-m-d");

// Validation
if ($name === '' || $price === '') {
$message = "Service name and price are required.";
$type = "error";
} elseif (!is_numeric($price) || (float)$price < 0) {
$message = "Price must be a valid number.";
$type = "error";
} else {

//  Check duplicate
$check = $conn->prepare("SELECT id FROM services WHERE name = :name LIMIT 1");
$check->execute([':name' => $name]);

if ($check->fetch(PDO::FETCH_ASSOC)) {
$message = "This service already exists.";
$type = "error";
} else {

// ✅ Insert
$stmt = $conn->prepare("
INSERT INTO services (name, description, price, created_at)
VALUES (:name, :description, :price, :created_at)
");

$stmt->execute([
':name' => $name,
':description' => $description,
':price' => $price,
':created_at' => $created_at
]);

$message = "Service added successfully.";
$type = "success";
}
}
}

// list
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
<title>Services</title>

<?php require "../../../layouts/styles.php"; ?>
</head>

<body id="page-top">
<div id="wrapper">

<?php include "../../../main-sidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php require "../../../layouts/header.php"; ?>


<div class="container-fluid">
<?php if ($message != "") { ?>
<div class="alert alert-<?php echo ($type == "success") ? "success" : "danger"; ?>">
<?php echo htmlspecialchars($message); ?>
</div>
<?php } ?>


<button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#addServiceModal">
Add Service
</button>

<!-- Modal Add Service -->
<div class="modal fade" id="addServiceModal" tabindex="-1" role="dialog" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">

    <div class="modal-header">
        <h5 class="modal-title">Add New Service</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">×</span>
        </button>
    </div>

    <form method="post">
        <div class="modal-body">

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control" required>
            </div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control" rows="3"></textarea>
</div>

<div class="form-group">
    <label>Price</label>
    <input type="number" step="0.01" name="price" class="form-control" required>
</div>

</div>

<div class="modal-footer">
<button class="btn btn-secondary" type="button" data-dismiss="modal">Close</button>
<button type="submit" name="save" class="btn btn-primary">Save</button>
</div>
</form>

        </div>
    </div>
</div>

<table class="table table-striped">
    <thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Description</th>
        <th>Price</th>
        <th>Created At</th>
        <th style="width:260px;">Actions</th>
    </tr>
    </thead>
    <tbody>
<?php foreach ($services as $service): ?>
<tr>
<td><?= $service['id']; ?></td>
<td><?= htmlspecialchars($service['name']); ?></td>
<td><?= htmlspecialchars($service['description']); ?></td>
<td><?= htmlspecialchars($service['price']); ?></td>
<td><?= htmlspecialchars($service['created_at']); ?></td>
<td>
<a href="show.php?id=<?= $service['id']; ?>" class="btn btn-primary btn-sm">Show</a>


<a href="editService.php?id=<?= $service['id']; ?>" class="btn btn-success btn-sm">Update</a>

<a href="delete.php?id=<?= $service['id']; ?>" class="btn btn-danger btn-sm"
    onclick="return confirm('Are you sure?')">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

<?php require "../../../layouts/footer.php"; ?>
</div>
</div>

<?php require "../../../layouts/scripts.php"; ?>
</body>
</html>
