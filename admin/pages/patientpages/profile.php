<?php
require_once __DIR__ . "/../../patient_guard.php";
require_once __DIR__ . "/../../connectiondb.php"; 

$patientId = $_SESSION['patient_id'] ?? 0;

$stmt = $conn->prepare("SELECT name, email FROM patients WHERE id = :id");
$stmt->execute([':id' => $patientId]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

$name  = $patient['name']  ?? 'Patient';
$email = $patient['email'] ?? '—';


$message = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $current = $_POST['current_password'] ?? '';
    $new     = $_POST['new_password'] ?? '';

    if (!empty($current) && !empty($new)) {

        $stmt = $conn->prepare("SELECT password FROM patients WHERE id = :id");
        $stmt->execute([':id' => $patientId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row && password_verify($current, $row['password'])) {

            // تشفير الجديدة
            $hashed = password_hash($new, PASSWORD_DEFAULT);

            // تحديثها
            $update = $conn->prepare("UPDATE patients SET password = :p WHERE id = :id");
            $update->execute([
                ':p'  => $hashed,
                ':id' => $patientId
            ]);

            $message = "Password updated successfully.";
        } else {
            $message = "Current password is incorrect.";
        }

    } else {
        $message = "Please fill all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Patient - Profile</title>

  <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

<?php require_once __DIR__ . "/../../patientsidebar.php"; ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">
  <span class="ml-3 font-weight-bold text-primary">Patient Panel</span>
</nav>

<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800">Profile</h1>

<div class="card shadow mb-4">
<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">My Account</h6>
</div>

<div class="card-body">

<p><strong>Name:</strong> <?php echo htmlspecialchars($name); ?></p>
<p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>

<hr>

<h6 class="font-weight-bold">Change Password</h6>

<?php if($message): ?>
<div class="alert alert-info"><?php echo htmlspecialchars($message); ?></div>
<?php endif; ?>

<form method="post">

<div class="form-group">
<label>Current Password</label>
<input type="password" name="current_password" class="form-control" required>
</div>

<div class="form-group">
<label>New Password</label>
<input type="password" name="new_password" class="form-control" required>
</div>

<button class="btn btn-primary">Update Password</button>

</form>

</div>
</div>

</div>
</div>
</div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>

</body>
</html>
