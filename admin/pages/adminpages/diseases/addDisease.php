<?php
require_once "../../../admin_guard.php";
require_once __DIR__ . "/../../../connectiondb.php";

function make_slug($text) {
$text = trim($text);
$text = strtolower($text);
$text = preg_replace('/[^a-z0-9\s-]/', '', $text);
$text = preg_replace('/\s+/', '-', $text);
$text = preg_replace('/-+/', '-', $text);
return $text;
}

if (isset($_POST['save'])) {
$name = trim($_POST['name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($name === '' || $description === '') {
    $add_error = "Please fill all fields.";
} else {

    $slug = make_slug($name);

    
    $baseSlug = $slug;
    $i = 1;
    while (true) {
        $check = $conn->prepare("SELECT id FROM diseases WHERE slug = :slug LIMIT 1");
        $check->bindParam(":slug", $slug);
        $check->execute();
        if ($check->rowCount() == 0) break;
        $slug = $baseSlug . "-" . $i;
        $i++;
    }

    $stmt = $conn->prepare("INSERT INTO diseases (name, slug, description) VALUES (:name, :slug, :description)");
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':slug', $slug);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    header("Location: diseases.php");
    exit;
}
}
?>
