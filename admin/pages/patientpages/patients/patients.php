<?php
    require_once __DIR__ . "/../../../connectiondb.php";

if (session_status() === PHP_SESSION_NONE) session_start();

if (!isset($_SESSION['patient'])) {
    header("Location: ../../../login.php");
    exit;
}


require "../../../connectionDb.php";

if (isset($_POST['save'])) {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $today = date("m.d.y");

 

    $stmt = $conn->prepare("INSERT INTO  patients (name, description, created_at) VALUES (:name,:description, :today)");
    $stmt->bindParam(':name', $name);
   
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':today', $today);

    $stmt->execute();


    header('location:patients.php');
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


    <?php define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');  ?>
    <?php require BASE_PATH . "layouts/styles.php";  ?>

</head>

<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php include(BASE_PATH .  'doctorsidebar.php');  ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require BASE_PATH . "layouts/header.php"; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->



                <div class="container-fluid">

                    <!-- Button trigger modal -->
                    <a href="addpatient.php" class="btn btn-primary" >
                        Add New patient
                    </a>




                    <?php
                    $stmt = $conn->prepare("SELECT * FROM  patients");
                    $stmt->execute();
                    $patients = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    ?>
                    <table class="table table-striped">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Phone</th>
                                <th scope="col">Age</th>
                                <th scope="col">Address</th>
                                <th scope="col">registerd_at </th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($patients as $patient) {
                            ?>
                                <tr>
                                    <th scope="row"><?php echo $patient['id']; ?></th>
                                    <td><?php echo $patient['name']; ?></td>
                                    <td><?php echo $patient['email']; ?></td>
                                    <td><?php echo $patient['phone']; ?></td>
                                    
                                    <td><?php echo $patient['age']; ?></td>
                                    <td><?php echo $patient['address']; ?></td>
                                    <td><?php echo $patient['registerd_at']; ?></td>
                                    <td>
                                        <a href="show.php?id=<?php echo $patient['id']; ?>" class="btn btn-primary btn-sm">Show</a>
                                        <button class="btn btn-success btn-sm">Update</button>
                                        <a href="delete.php?id=<?php echo $patient['id']; ?>" class="btn btn-danger btn-sm">Delete</a>
                                    </td>
                                </tr>
                            <?php } ?>

                        </tbody>
                    </table>
                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require BASE_PATH . "layouts/footer.php";  ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <?php require BASE_PATH . "layouts/scripts.php";  ?>



</body>

</html>