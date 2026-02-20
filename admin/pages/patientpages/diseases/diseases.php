<?php
require_once __DIR__ . "/../../../patient_guard.php";
require_once __DIR__ . "/../../../connectiondb.php"; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Patient - Diseases</title>

  <!-- SB Admin CSS -->
  <link href="/clink/admin/vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="/clink/admin/css/sb-admin-2.min.css" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">

  <!-- Patient Sidebar -->
  <?php require_once __DIR__ . "/../../../patientsidebar.php"; ?>

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

      <!-- Topbar -->
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <span class="ml-3 font-weight-bold text-primary">Patient Panel</span>
      </nav>

      <div class="container-fluid">

        <div class="d-sm-flex align-items-center justify-content-between mb-4">
          <h1 class="h3 mb-0 text-gray-800">Diseases</h1>
        </div>

        <?php
      
        $stmt = $conn->prepare("SELECT id, name, description FROM diseases ORDER BY id DESC");
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>

        <div class="card shadow mb-4">
          <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Diseases List</h6>
          </div>
          <div class="card-body">
            <?php if (empty($rows)): ?>
              <div class="alert alert-info mb-0">No diseases found.</div>
            <?php else: ?>
              <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                  <thead>
                    <tr>
                      <th>#</th>
                      <th>Name</th>
                      <th>Description</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($rows as $d): ?>
                      <tr>
                        <td><?php echo (int)$d['id']; ?></td>
                        <td><?php echo htmlspecialchars($d['name'] ?? ''); ?></td>
                        <td><?php echo htmlspecialchars($d['description'] ?? ''); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </div>
        </div>

      </div>
    </div>

    <!-- Footer -->
    <footer class="sticky-footer bg-white">
      <div class="container my-auto">
        <div class="copyright text-center my-auto">
          <span>Patient Panel</span>
        </div>
      </div>
    </footer>

  </div>
</div>

<script src="/clink/admin/vendor/jquery/jquery.min.js"></script>
<script src="/clink/admin/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="/clink/admin/js/sb-admin-2.min.js"></script>

</body>
</html>
