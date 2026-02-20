<?php
require_once __DIR__ . "/../../../connectiondb.php";

$add_error = "";
$success = "";


if (!function_exists('make_slug')) {
function make_slug($text) {
$text = trim($text);
$text = mb_strtolower($text, 'UTF-8');
$text = preg_replace('/[^\p{Arabic}\p{L}\p{N}\s-]+/u', '', $text);
$text = preg_replace('/[\s-]+/', '-', $text);
return trim($text, '-');
}
}

if (isset($_POST['save'])) {

$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');
$today = date("Y-m-d");

// Validation
if ($name === '' || $description === '') {
$add_error = "Please fill all fields.";
} else {

//  Duplicate department name 
$checkName = $conn->prepare("SELECT id FROM departments WHERE name = :name LIMIT 1");
$checkName->execute([':name' => $name]);

if ($checkName->fetch(PDO::FETCH_ASSOC)) {
    $add_error = "This department already exists.";
} else {

    // Generate slug
    $slug = make_slug($name);
    if ($slug === '') {
        $slug = "dept";
    }

    //  Ensure slug unique
    $baseSlug = $slug;
    $i = 1;

    while (true) {
        $checkSlug = $conn->prepare("SELECT id FROM departments WHERE slug = :slug LIMIT 1");
        $checkSlug->execute([':slug' => $slug]);

        if (!$checkSlug->fetch(PDO::FETCH_ASSOC)) {
            break;
        }

        $slug = $baseSlug . "-" . $i;
        $i++;
    }

    //  Insert
    $stmt = $conn->prepare("
        INSERT INTO departments (name, slug, description, created_at)
        VALUES (:name, :slug, :description, :created_at)
    ");

    $stmt->execute([
        ':name' => $name,
        ':slug' => $slug,
        ':description' => $description,
        ':created_at' => $today
    ]);

    header("Location: departments.php?success=1");
    exit();
}
}
}

if (isset($_GET['success'])) {
$success = "Department added successfully.";
}
?>
<?php if (!empty($add_error)) { ?>
<div class="alert alert-danger">
<?php echo htmlspecialchars($add_error); ?>
</div>
<?php } ?>

<?php if (!empty($success)) { ?>
<div class="alert alert-success">
<?php echo htmlspecialchars($success); ?>
</div>
<?php } ?>


<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>SB Admin 2 - Departments</title>

<?php define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/'); ?>
<?php require BASE_PATH . "layouts/styles.php"; ?>
</head>

<body id="page-top">

<div id="wrapper">

<?php include(BASE_PATH . 'main-sidebar.php'); ?>

<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

    <?php require BASE_PATH . "layouts/header.php"; ?>

<div class="container-fluid">


<button type="button" class="btn btn-primary mb-3" data-toggle="modal" data-target="#exampleModal">
Add Department
</button>

<div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">

<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Add New Department</h5>
<button type="button" class="close" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">&times;</span>
</button>
</div>

<form method="post">
<div class="modal-body">

<?php if (!empty($add_error)): ?>
<div class="alert alert-danger"><?= $add_error ?></div>
<?php endif; ?>

<div class="form-group">
<label for="name">Name</label>
<input type="text" name="name" class="form-control" id="name" required>
</div>

<div class="form-group">
<label for="description">Description</label>
<textarea class="form-control" name="description" id="description" rows="3" required></textarea>
</div>

</div>

<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
<button type="submit" name="save" class="btn btn-primary">Save</button>
</div>
</form>

</div>
</div>
</div>

<?php
$stmt = $conn->prepare("SELECT * FROM departments ORDER BY id DESC");
$stmt->execute();
$departments = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="card shadow mb-4">
<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Departments List</h6>
</div>
<div class="card-body">
    <div class="table-responsive">

<table class="table table-bordered table-striped" width="100%" cellspacing="0">
<thead>
    <tr>
        <th>#</th>
        <th>Name</th>
        <th>Description</th>
        <th>Created At</th>
        <th>Actions</th>
    </tr>
</thead>

<tbody>
<?php foreach ($departments as $dept): ?>
    <tr>
        <td><?= (int)$dept['id']; ?></td>
        <td><?= htmlspecialchars($dept['name']); ?></td>
        <td><?= htmlspecialchars($dept['description']); ?></td>
        <td><?= htmlspecialchars($dept['created_at']); ?></td>

        <td>
            <a href="showDept.php?slug=<?= urlencode($dept['slug']); ?>" class="btn btn-primary btn-sm">
                Show
            </a>

            
            <a href="editDept.php?id=<?= (int)$dept['id']; ?>" class="btn btn-success btn-sm">
                Update
            </a>

            <a href="Deletedept.php?id=<?= (int)$dept['id']; ?>" class="btn btn-danger btn-sm"
                onclick="return confirm('Are you sure you want to delete this department?');">
                Delete
            </a>
        </td>
    </tr>
<?php endforeach; ?>
</tbody>

</table>

    </div>
</div>
</div>

</div>
</div>

<?php require BASE_PATH . "layouts/footer.php"; ?>
</div>
</div>

<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>

<?php require BASE_PATH . "layouts/scripts.php"; ?>
</body>
</html>
