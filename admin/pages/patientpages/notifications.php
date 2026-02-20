<?php
session_start();
  require_once $_SERVER['DOCUMENT_ROOT'] . "/clink/admin/connectiondb.php";
if (!isset($conn)) { die("DB connection missing"); }



if (!isset($_SESSION['patient']) || $_SESSION['patient'] != 1 || !isset($_SESSION['patient_id'])) {
    die("Access denied");
}

$patient_id = (int)$_SESSION['patient_id'];



if (!isset($conn)) {
    die("DB connection not found. Check connectiondb.php path or variable name (\$conn).");
}

$sql = "
    SELECT id, title, body, is_read, created_at
    FROM notifications
    WHERE user_type = 'patient' AND user_id = ?
    ORDER BY created_at DESC, id DESC
";
$stmt = $conn->prepare($sql);
$stmt->execute([$patient_id]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Notifications</title>
  <style>
    body { font-family: Arial, sans-serif; padding: 20px; }
    .card { background: #fff3cd; border: 1px solid #ffeeba; padding: 15px; margin-bottom: 12px; border-radius: 8px; }
    .title { font-weight: bold; margin-bottom: 8px; }
    .time { color: #555; font-size: 12px; margin-top: 10px; }
    .empty { color: #777; padding: 20px; }
  </style>
</head>
<body>

<h2>My Notifications</h2>

<?php if (empty($notifications)) : ?>
  <div class="empty">No notifications yet.</div>
<?php else: ?>
  <?php foreach ($notifications as $n): ?>
    <div class="card">
      <div class="title"><?php echo htmlspecialchars($n['title']); ?></div>
      <div><?php echo nl2br(htmlspecialchars($n['body'])); ?></div>
      <div class="time"><?php echo htmlspecialchars($n['created_at']); ?></div>
    </div>
  <?php endforeach; ?>
<?php endif; ?>

</body>
</html>
