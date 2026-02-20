<?php
require_once __DIR__ . "/../../../doctor_guard.php";
require_once __DIR__ . "/../../../connectiondb.php"; 
define("BASE_PATH", realpath(__DIR__ . "/../../../") . "/"); 
?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<title>Doctor - Patients</title>

<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

<?php require BASE_PATH . "doctorsidebar.php"; ?>
<div id="content-wrapper" class="d-flex flex-column">


<!-- Main Content -->
<div id="content">

<!-- Topbar -->
<?php require BASE_PATH . "layouts/header.php"; ?>
<!-- End Topbar -->

<div class="container-fluid">

<div class="d-sm-flex align-items-center justify-content-between mb-4">
<h1 class="h3 mb-0 text-gray-800">Patients</h1>
</div>

<?php

$stmt = $conn->prepare("SELECT id, name, email, phone, age, address, registerd_at FROM patients ORDER BY id DESC");
$stmt->execute();
$patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow mb-4">
<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Patients List</h6>
</div>
<div class="card-body">
    <div class="table-responsive">
        <table class="table table-bordered" width="100%" cellspacing="0">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Age</th>
                    <th>Address</th>
                    <th>Registered At</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($patients as $patient) : ?>
                    <tr>
                        <td><?php echo (int)$patient['id']; ?></td>
                        <td><?php echo htmlspecialchars($patient['name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($patient['email'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($patient['phone'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($patient['age'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($patient['address'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($patient['registerd_at'] ?? ''); ?></td>
                        <td>
                            <a href="show.php?id=<?php echo (int)$patient['id']; ?>" class="btn btn-primary btn-sm">
                                Show
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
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
