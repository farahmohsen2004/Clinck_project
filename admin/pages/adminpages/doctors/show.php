<?php
require_once __DIR__ . "/../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header("Location: doctors.php");
    exit;
}

$stmt = $conn->prepare("
    SELECT d.*, dep.name AS department_name
    FROM doctors d
    LEFT JOIN departments dep ON dep.id = d.dept_id
    WHERE d.id = :id
");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$doctor = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$doctor) {
    header("Location: doctors.php");
    exit;
}

include __DIR__ . "/../../../layouts/styles.php";
include __DIR__ . "/../../../layouts/header.php";
?>

<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Doctor Details</h1>

    <div class="card shadow mb-4">
        <div class="card-body">

<p><strong>ID:</strong> <?= (int)$doctor['id'] ?></p>
<p><strong>Name:</strong> <?= htmlspecialchars($doctor['name'] ?? '') ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($doctor['email'] ?? '') ?></p>
<p><strong>Phone:</strong> <?= htmlspecialchars($doctor['phone'] ?? '') ?></p>
<p><strong>Year Appointment:</strong> <?= htmlspecialchars($doctor['year_appointment'] ?? '') ?></p>
<p><strong>Department:</strong> <?= htmlspecialchars($doctor['department_name'] ?? '') ?></p>

<hr>

<p class="mb-2"><strong>Image:</strong></p>

<?php
$imgName = $doctor['image'] ?? '';
$imgWebPath = "/clink/uploads/" . $imgName;

?>

<?php if (!empty($imgName)): ?>
    <img
        src="<?= htmlspecialchars($imgWebPath) ?>"
        width="180"
        class="img-thumbnail"
        alt="Doctor image"
        onerror="this.style.display='none'; document.getElementById('noimg').style.display='block';"
    >
    <div id="noimg" style="display:none;" class="text-muted">Image not found.</div>
<?php else: ?>
    <div class="text-muted">No image uploaded.</div>
<?php endif; ?>

<hr>

<a href="doctors.php" class="btn btn-secondary btn-sm">
    ← Back to Doctors
</a>

</div>
</div>

</div>

<?php
include __DIR__ . "/../../../layouts/scripts.php";
include __DIR__ . "/../../../layouts/footer.php";
?>
