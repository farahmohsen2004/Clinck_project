<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";


$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
header("Location: doctors.php");
exit;
}

$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
header("Location: doctors.php");
exit;
}

if (isset($_POST['update'])) {

$id = (int)$_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$year_appointment = $_POST['year_appointment'];
$dept_id = (int)$_POST['dept_id'];

$stmt = $conn->prepare("UPDATE doctors 
SET name = :name,
email = :email,
phone = :phone,
year_appointment = :year_appointment,
dept_id = :dept_id
WHERE id = :id");

$stmt->bindParam(':name', $name);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':phone', $phone);
$stmt->bindParam(':year_appointment', $year_appointment);
$stmt->bindParam(':dept_id', $dept_id);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

header("Location: doctors.php");
exit;
}

$departments = $conn->query("SELECT * FROM departments")->fetchAll(PDO::FETCH_ASSOC);

include __DIR__ . "/../../../layouts/styles.php";
include __DIR__ . "/../../../layouts/header.php";
?>

<div class="container mt-4">
<h2>Edit Doctor</h2>

<form method="POST">
<input type="hidden" name="id" value="<?= (int)$doctor['id']; ?>">

<div class="form-group">
<label>Name</label>
<input type="text" name="name" class="form-control"
value="<?= htmlspecialchars($doctor['name']); ?>" required>
</div>

<div class="form-group">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?= htmlspecialchars($doctor['email']); ?>" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?= htmlspecialchars($doctor['phone']); ?>" required>
</div>

<div class="form-group">
<label>Year Appointment</label>
<input type="date" name="year_appointment" class="form-control"
value="<?= htmlspecialchars($doctor['year_appointment']); ?>" required>
</div>

<div class="form-group">
<label>Department</label>
<select name="dept_id" class="form-control" required>
<?php foreach ($departments as $dept): ?>
<option value="<?= (int)$dept['id']; ?>"
    <?= ((int)$dept['id'] === (int)$doctor['dept_id']) ? 'selected' : ''; ?>>
    <?= htmlspecialchars($dept['name']); ?>
</option>
<?php endforeach; ?>
</select>
</div>

<button type="submit" name="update" class="btn btn-success">Update</button>
<a href="doctors.php" class="btn btn-secondary">Cancel</a>
</form>
</div>

<?php
include __DIR__ . "/../../../layouts/footer.php";
include __DIR__ . "/../../../layouts/scripts.php";