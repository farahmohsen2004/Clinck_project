<?php
require_once __DIR__ . "/../../../connectiondb.php";
if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['doctor'])) {
header("Location: ../../../login.php");
exit;
}

require "../../../connectiondb.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

<title>Doctors</title>

<?php
define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');

define("DOCTORS_URL", "/clink/admin/pages/adminpages/doctors/");
define("UPLOADS_URL", "/clink/admin/layouts/uploads/"); 
?>

<?php require BASE_PATH . "layouts/styles.php"; ?>

</head>

<body id="page-top">

<div id="wrapper">

<!-- Sidebar -->
<?php include(BASE_PATH . 'main-sidebar.php'); ?>
<!-- End Sidebar -->

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

    <!-- Topbar -->
    <?php require BASE_PATH . "layouts/header.php"; ?>
    <!-- End of Topbar -->

    <div class="container-fluid">

        <a href="<?= DOCTORS_URL ?>addDoctor.php" class="btn btn-primary mb-3">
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
                <th scope="col">#</th>
                <th scope="col">Name</th>
                <th scope="col">Phone</th>
                <th scope="col">Email</th>
                <th scope="col">Year Of Appointments</th>
                <th scope="col">Photo</th>
                <th scope="col">Departments</th>
                <th scope="col">Actions</th>
            </tr>
            </thead>

            <tbody>
            <?php foreach ($doctors as $doctor): ?>
                <tr>
                    <th scope="row"><?= (int)$doctor['id']; ?></th>
                    <td><?= htmlspecialchars($doctor['name']); ?></td>
                    <td><?= htmlspecialchars($doctor['phone']); ?></td>
                    <td><?= htmlspecialchars($doctor['email']); ?></td>
                    <td><?= htmlspecialchars($doctor['year_appointment']); ?></td>

                    <td>
                        <?php if (!empty($doctor['image'])): ?>
                            <img src="<?= UPLOADS_URL . htmlspecialchars($doctor['image']); ?>"
                                    alt="Doctor image" width="50" height="50">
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
                        <!-- Show -->
                        <a href="<?= DOCTORS_URL ?>show.php?id=<?= (int)$doctor['id']; ?>"
                            class="btn btn-primary btn-sm">Show</a>

                        <!-- Update/Edit -->
                        <a href="<?= DOCTORS_URL ?>editDoctor.php?id=<?= (int)$doctor['id']; ?>"
                            class="btn btn-warning btn-sm">Update</a>

                        <!--  Delete -->
                        <a href="<?= DOCTORS_URL ?>delete.php?id=<?= (int)$doctor['id']; ?>"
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
<!-- End Footer -->
</div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

<?php require BASE_PATH . "layouts/scripts.php"; ?>

</body>
</html>
