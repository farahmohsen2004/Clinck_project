[<?php
    require_once __DIR__ . "/../../../connectiondb.php";

    $errors = [];
    $old = [
        'name' => '',
        'phone' => '',
        'email' => ''
    ];

    if (isset($_POST['add_patient'])) {

      
        $name  = trim($_POST['name'] ?? '');
        $phone = trim($_POST['phone'] ?? '');
        $email = strtolower(trim($_POST['email'] ?? ''));
        $password = $_POST['password'] ?? '';

        $old['name']  = $name;
        $old['phone'] = $phone;
        $old['email'] = $email;

        // Validation
        if ($name === '') $errors[] = "Patient name is required.";
        if ($phone === '') $errors[] = "Phone is required.";
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
        if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";

        // Duplicate email check (patients)
        if (empty($errors)) {
            $check = $conn->prepare("SELECT id FROM patients WHERE email = :email LIMIT 1");
            $check->execute([':email' => $email]);
            if ($check->fetch(PDO::FETCH_ASSOC)) {
                $errors[] = "This patient already exists (same email).";
            }
        }

        if (empty($errors)) {
            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare("
            INSERT INTO patients (name, phone, email, password)
            VALUES (:name, :phone, :email, :password)
        ");

            $stmt->execute([
                ':name' => $name,
                ':phone' => $phone,
                ':email' => $email,
                ':password' => $hashedPassword
            ]);

            header("Location: patients.php?success=1");
            exit();
        }
    }
    ?>
<?php if (!empty($errors)) { ?>
    <div class="alert alert-danger">
        <ul class="mb-0">
            <?php foreach ($errors as $e) { ?>
                <li><?php echo htmlspecialchars($e); ?></li>
            <?php } ?>
        </ul>
    </div>
<?php } ?>

<?php if (isset($_GET['success'])) { ?>
    <div class="alert alert-success">Patient added successfully.</div>
<?php } ?>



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


    <div id="wrapper">

        <?php include(BASE_PATH .  'main-sidebar.php');  ?>

        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">
                <?php require BASE_PATH . "layouts/header.php"; ?>


<div class="container-fluid">
<form method="post" enctype="multipart/form-data">
<div class="row">
<div class="col-sm-12 col-md-4">
<div class="mb-3">
    <label for="name" class="form-label">Patient Name</label>
    <input type="text" name="name" class="form-control" id="name" placeholder="Patient Name">
</div>
</div>
<div class="col-sm-12 col-md-4">
<div class="mb-3">
    <label for="email" class="form-label">Patient Email</label>
    <input type="text" name="email" class="form-control" id="email" placeholder="Patient Email">
</div>
</div>
<div class="col-sm-12 col-md-4">
<div class="mb-3">
    <label for="password" class="form-label">Patient Password</label>
    <input type="password" name="password" class="form-control" id="password" placeholder="Patient Password">
</div>
</div>
</div>
<div class="row">
                            <div class="col-sm-12 col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">Patient Phone Number</label>
    <input type="number" name="phone" class="form-control" id="phone" placeholder="Patient Phone Number">
</div>
</div>

<div class="col-sm-12 col-md-6">
<div class="mb-3">
    <label for="age" class="form-label">Patient Age</label>
    <input type="number" name="age" class="form-control" id="age">
</div>
</div>
</div>

<div class="row">
<div class="col-sm-12 md-3">

<textarea name="address" class="form-control" id="address"></textarea>

</div>
</div>
<div class="row">
<div class="col-sm-12 md-3">

<button type="submit" name="add_patient" class="btn btn-primary">Add New Patient</button>

</div>
</div>


</form>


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