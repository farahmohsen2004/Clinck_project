<?php
require_once "../../../connectiondb.php";
if (!isset($conn)) {
die("DB connection not found. Check connectiondb.php path.");
}

$errors = [];

$errors = [];
$success = "";


if (isset($_POST['add_doctor'])) {

$name  = trim($_POST['name'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$year_appointment = $_POST['year_appointment'] ?? '';
$dept_id = $_POST['dept_id'] ?? '';

//  Validation
if ($name === '') $errors[] = "Doctor name is required.";
if ($phone === '') $errors[] = "Phone is required.";
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Valid email is required.";
if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters.";
if ($year_appointment === '') $errors[] = "Year of appointment is required.";
if ($dept_id === '' || !ctype_digit((string)$dept_id)) $errors[] = "Please select a valid department.";

//  Check duplicate email
if (empty($errors)) {
$check = $conn->prepare("SELECT id FROM doctors WHERE email = :email LIMIT 1");
$check->execute([':email' => $email]);
if ($check->fetch(PDO::FETCH_ASSOC)) {
    $errors[] = "This doctor already exists (same email).";
}
}

//  Image validation 
$new_name = null;
if (empty($errors)) {
if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Doctor image is required.";
} else {
    $imageName = $_FILES['image']['name'];
    $image_tmp = $_FILES['image']['tmp_name'];

    $ext = strtolower(pathinfo($imageName, PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
        $errors[] = "Only JPG, JPEG, PNG, WEBP images are allowed.";
    } else {
        $new_name = uniqid("doc_", true) . '.' . $ext;

        $uploadDir = rtrim($_SERVER['DOCUMENT_ROOT'], '/\\') . "/clink/uploads/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $path = $uploadDir . $new_name;

        if (!move_uploaded_file($image_tmp, $path)) {
            $errors[] = "Failed to upload image.";
        }
    }
}
}

//  Insert
if (empty($errors)) {
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO doctors (name, phone, email, password, year_appointment, image, dept_id)
    VALUES (:name, :phone, :email, :password, :year_appointment, :image, :dept_id)
");

$stmt->execute([
    ':name' => $name,
    ':phone' => $phone,
    ':email' => $email,
    ':password' => $hashedPassword,
    ':year_appointment' => $year_appointment,
    ':image' => $new_name,
    ':dept_id' => (int)$dept_id
]);

header("Location: doctors.php?added=1");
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

<?php if (isset($_GET['added'])) { ?>
<div class="alert alert-success">Doctor added successfully.</div>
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
<div class="col-sm-12 col-md-6">
    <div class="mb-3">
        <label for="name" class="form-label">Doctor Name</label>
        <input type="text" name="name" class="form-control" id="name" placeholder="Doctor Name">
    </div>
</div>
<div class="col-sm-12 col-md-6">
    <div class="mb-3">
        <label for="phone" class="form-label">Doctor Phone Number</label>
        <input type="number" name="phone" class="form-control" id="phone" placeholder="Doctor Phone Number">
    </div>
</div>
</div>
<div class="row">
<div class="col-sm-12 col-md-6">
<div class="mb-3">
    <label for="email" class="form-label">Doctor Email</label>
    <input type="text" name="email" class="form-control" id="email" placeholder="Doctor Email">
</div>
</div>
<div class="col-sm-12 col-md-6">
<div class="mb-3">
    <label for="password" class="form-label">Doctor Password</label>
    <input type="password" name="password" class="form-control" id="password" placeholder="Doctor Password">
</div>
</div>
</div>
<div class="row">
<div class="col-sm-12 col-md-6">
<div class="mb-3">
<label for="year_appointment" class="form-label">Yera Of Appointment</label>
<input type="date" name="year_appointment" class="form-control" id="year_appointment">
</div>
</div>
<div class="col-sm-12 col-md-6">
<div class="mb-3">
<label for="dept_id" class="form-label">Department</label>
<?php
$stmt = $conn->prepare("SELECT * FROM departments");
$stmt->execute();
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>
<select name="dept_id" id="dept_id" class="form-control">
<?php foreach ($departments as $dept) {
?>
<option value="<?php echo $dept['id']; ?>"><?php echo $dept['name']; ?></option>
<?php } ?>
</select>
</div>
</div>
</div>
<div class="row">
<div class="col-sm-12 md-3">

<label for="image" class="form-label">Doctor Image</label>
<input class="form-control" name="image" type="file" id="image">

</div>
</div>
<div class="row">
<div class="col-sm-12 md-3">

    <button type="submit" name="add_doctor" class="btn btn-primary">Add New Doctor</button>

</div>
</div>


</form>


</div>
<!-- /.container-fluid -->

</div>

<?php require BASE_PATH . "layouts/footer.php";  ?>

</div>


</div>



<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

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