<?php
require_once "../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
header("Location: departments.php");
exit;
}

$stmt = $conn->prepare("SELECT * FROM departments WHERE id = :id");
$stmt->bindParam(":id", $id, PDO::PARAM_INT);
$stmt->execute();
$dept = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$dept) {
header("Location: departments.php");
exit;
}

function make_slug($text) {
$text = trim($text);
$text = strtolower($text);
$text = preg_replace('/[^a-z0-9\s-]/', '', $text);
$text = preg_replace('/\s+/', '-', $text);
$text = preg_replace('/-+/', '-', $text);
return $text;
}

$error = null;

if (isset($_POST['update'])) {

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '' || $description === '') {
$error = "Please fill all fields.";
} else {


if ($name == $dept['name'] && $description == $dept['description']) {
$error = "You did not change anything.";
} else {


$slug = $dept['slug'];
if ($name !== $dept['name']) {
$slug = make_slug($name);


$baseSlug = $slug;
$i = 1;
while (true) {
    $check = $conn->prepare("SELECT id FROM departments WHERE slug = :slug AND id <> :id LIMIT 1");
    $check->bindParam(":slug", $slug);
    $check->bindParam(":id", $id, PDO::PARAM_INT);
    $check->execute();
    if ($check->rowCount() == 0) break;
    $slug = $baseSlug . "-" . $i;
    $i++;
}
}

$update = $conn->prepare("UPDATE departments
                SET name = :name,
                    slug = :slug,
                    description = :description
                WHERE id = :id");
$update->bindParam(":name", $name);
$update->bindParam(":slug", $slug);
$update->bindParam(":description", $description);
$update->bindParam(":id", $id, PDO::PARAM_INT);
$update->execute();

header("Location: departments.php");
exit;
}
}

$dept['name'] = $name;
$dept['description'] = $description;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Edit Department</title>

<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

<?php include(BASE_PATH . "main-sidebar.php"); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<?php require BASE_PATH . "layouts/header.php"; ?>

<div class="container-fluid">
<h1 class="h3 mb-4 text-gray-800">Edit Department</h1>

<?php if ($error): ?>
    <div class="alert alert-warning">
        <?= htmlspecialchars($error); ?>
    </div>
<?php endif; ?>

<div class="card shadow mb-4">
    <div class="card-body">

        <form method="POST">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                        value="<?= htmlspecialchars($dept['name']); ?>" required>
            </div>

            <div class="form-group">
                <label>Description</label>
                <textarea name="description" class="form-control" rows="4" required><?= htmlspecialchars($dept['description']); ?></textarea>
            </div>

            <button type="submit" name="update" class="btn btn-success">Update</button>
            <a href="departments.php" class="btn btn-secondary">Cancel</a>
        </form>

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
