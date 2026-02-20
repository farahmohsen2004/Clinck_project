<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patients</title>

    <?php define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/'); ?>
    <?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

<?php include(BASE_PATH . 'main-sidebar.php'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php require BASE_PATH . "layouts/header.php"; ?>

<div class="container-fluid">

<a href="addpatient.php" class="btn btn-primary mb-3">
Add New Patient
</a>

<?php
$stmt = $conn->prepare("SELECT * FROM patients");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<table class="table table-striped">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Age</th>
<th>Address</th>

<th>Actions</th>
</tr>
</thead>
<tbody>

<?php foreach ($patients as $patient): ?>
<tr>
<td><?= $patient['id']; ?></td>
<td><?= htmlspecialchars($patient['name']); ?></td>
<td><?= htmlspecialchars($patient['email']); ?></td>
<td><?= htmlspecialchars($patient['phone']); ?></td>
<td><?= htmlspecialchars($patient['age']); ?></td>
<td><?= htmlspecialchars($patient['address']); ?></td>>

<td>
<a href="show.php?id=<?= $patient['id']; ?>"
class="btn btn-primary btn-sm">Show</a>

<a href="editPatient.php?id=<?= $patient['id']; ?>"
class="btn btn-success btn-sm">Update</a>

<a href="delete.php?id=<?= $patient['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?');">
Delete
</a>
</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>

</div>
</div>

<?php require BASE_PATH . "layouts/footer.php"; ?>
</div>
</div>

<?php require BASE_PATH . "layouts/scripts.php"; ?>

</body>
</html>
