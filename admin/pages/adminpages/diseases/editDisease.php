<?php
require_once "../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id <= 0) {
    header("Location: diseases.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM diseases WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$disease = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$disease) {
    header("Location: diseases.php");
    exit;
}

if (isset($_POST['update'])) {

    $name = $_POST['name'];
    $description = $_POST['description'];

    if ($name === $disease['name'] && $description === $disease['description']) {
        $error = "You did not change anything.";
    } else {

        $stmt = $conn->prepare("UPDATE diseases 
            SET name = :name,
                description = :description
            WHERE id = :id");

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":description", $description);
        $stmt->bindParam(":id", $id, PDO::PARAM_INT);
        $stmt->execute();

        header("Location: diseases.php");
        exit;
    }
}
?>

<?php include "../../../layouts/styles.php"; ?>
<?php include "../../../layouts/header.php"; ?>

<div class="container mt-4">
    <h2>Edit Disease</h2>

    <?php if (isset($error)): ?>
        <div class="alert alert-warning"><?= $error ?></div>
    <?php endif; ?>

    <form method="POST">

        <div class="form-group">
            <label>Name</label>
            <input type="text" name="name" class="form-control"
                   value="<?= htmlspecialchars($disease['name']); ?>" required>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" required><?= htmlspecialchars($disease['description']); ?></textarea>
        </div>

        <button type="submit" name="update" class="btn btn-success">
            Update
        </button>

        <a href="diseases.php" class="btn btn-secondary">
            Cancel
        </a>

    </form>
</div>

<?php include "../../../layouts/footer.php"; ?>
<?php include "../../../layouts/scripts.php"; ?>
