<?php

require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <title>Doctors</title>

    <?php define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/'); ?>
    <?php require BASE_PATH . "layouts/styles.php"; ?>

</head>

<body id="page-top">

<div id="wrapper">

    
<?php include(BASE_PATH . 'main-sidebar.php'); ?>


<div id="content-wrapper" class="d-flex flex-column">

<div id="content">



<div class="container-fluid">

<a href="addDoctor.php" class="btn btn-primary mb-3">
    Add New Doctor
</a>

<?php
$stmt = $conn->prepare("SELECT * FROM doctors");
$stmt->execute();
$doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

<table class="table table-striped">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Year Of Appointment</th>
<th>Photo</th>
<th>Department</th>
<th>Actions</th>
</tr>
</thead>

<tbody>
<?php foreach ($doctors as $doctor): ?>
<tr>
<td><?= $doctor['id']; ?></td>
<td><?= htmlspecialchars($doctor['name']); ?></td>
<td><?= htmlspecialchars($doctor['phone']); ?></td>
<td><?= htmlspecialchars($doctor['email']); ?></td>
<td><?= htmlspecialchars($doctor['year_appointment']); ?></td>

<td>
<?php if (!empty($doctor['image'])): ?>
<img src="../../../upload/<?= htmlspecialchars($doctor['image']); ?>"
width="50" height="50">
<?php else: ?>
No image
<?php endif; ?>
</td>

<td>
<?php
$query = $conn->prepare("SELECT name FROM departments WHERE id = ?");
$query->execute([$doctor['dept_id']]);
$department = $query->fetch(PDO::FETCH_ASSOC);
echo $department ? htmlspecialchars($department['name']) : "N/A";
?>
</td>

<td>
<a href="show.php?id=<?= $doctor['id']; ?>"
class="btn btn-primary btn-sm">Show</a>

<a href="editDoctor.php?id=<?= $doctor['id']; ?>"
class="btn btn-success btn-sm">Update</a>

<a href="delete.php?id=<?= $doctor['id']; ?>"
class="btn btn-danger btn-sm"
onclick="return confirm('Are you sure?');">Delete</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

<!-- Footer -->
<?php require BASE_PATH . "layouts/footer.php"; ?>
</div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

<?php require BASE_PATH . "layouts/scripts.php"; ?>

</body>
</html>
