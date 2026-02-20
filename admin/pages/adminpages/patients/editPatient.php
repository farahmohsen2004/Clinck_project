<?php
require_once "../../../admin_guard.php";
    require_once __DIR__ . "/../../../connectiondb.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: patients.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM patients WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$patient) {
    header("Location: patients.php");
    exit;
}


$message = "";

if (isset($_POST['update'])) {

    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $age   = trim($_POST['age']);
    $address = trim($_POST['address']);

    // إذا ما تغير ولا شي
    if (
        $name == $patient['name'] &&
        $email == $patient['email'] &&
        $phone == $patient['phone'] &&
        $age == $patient['age'] &&
        $address == $patient['address']
    ) {
        $message = "You did not change anything.";
    } else {

        $stmt = $conn->prepare("
            UPDATE patients 
            SET name = :name,
                email = :email,
                phone = :phone,
                age = :age,
                address = :address
            WHERE id = :id
        ");

        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':age', $age);
        $stmt->bindParam(':address', $address);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: patients.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>
    <?php include "../../../layouts/styles.php"; ?>
</head>
<body>

<?php include "../../../layouts/header.php"; ?>

<div class="container mt-4">
    <h2>Edit Patient</h2>

    <?php if ($message): ?>
        <div class="alert alert-warning"><?= $message ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($patient['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                   value="<?= htmlspecialchars($patient['email']); ?>" required>
        </div>

        <div class="form-group">
            <label>Phone</label>
            <input type="text" name="phone" class="form-control"
                   value="<?= htmlspecialchars($patient['phone']); ?>" required>
        </div>

        <div class="form-group">
            <label>Age</label>
            <input type="number" name="age" class="form-control"
                   value="<?= htmlspecialchars($patient['age']); ?>" required>
        </div>

        <div class="form-group">
            <label>Address</label>
            <input type="text" name="address" class="form-control"
                   value="<?= htmlspecialchars($patient['address']); ?>" required>
        </div>

        <button type="submit" name="update" class="btn btn-success">Update</button>
        <a href="patients.php" class="btn btn-secondary">Cancel</a>

    </form>
</div>

<?php include "../../../layouts/footer.php"; ?>
<?php include "../../../layouts/scripts.php"; ?>

</body>
</html>
