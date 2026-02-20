<?php

require_once __DIR__ . "/../../../connectiondb.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="">
<meta name="author" content="">

<title>SB Admin 2 - Dashboard</title>


<?php define("BASE_PATH", realpath(__DIR__ . '../../../../') . '/');  ?>
<?php require BASE_PATH . "layouts/styles.php";  ?>

</head>

<body id="page-top">


<div id="wrapper">


<?php include(BASE_PATH .  'main-sidebar.php');  ?>


<div id="content-wrapper" class="d-flex flex-column">

<div id="content">


<?php require BASE_PATH . "layouts/header.php"; ?>

<div class="container-fluid">

<?php

if (isset($_GET['slug'])) {
    $slug = $_GET['slug'];
    $stmt = $conn->prepare("SELECT * FROM diseases WHERE slug = '$slug'");
    $stmt->execute();
    $disease = $stmt->fetch(PDO::FETCH_ASSOC);

    var_dump($disease);
}







?>

</div>


</div>



<?php require BASE_PATH . "layouts/footer.php";  ?>

</div>


</div>

<a class="scroll-to-top rounded" href="#page-top">
<i class="fas fa-angle-up"></i>
</a>


<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
aria-hidden="true">
<div class="modal-dialog" role="document">
<div class="modal-content">
<div class="modal-header">
<h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
<button class="close" type="button" data-dismiss="modal" aria-label="Close">
    <span aria-hidden="true">×</span>
</button>
</div>
<div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
<div class="modal-footer">
<button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
<a class="btn btn-primary" href="login.html">Logout</a>
</div>
</div>
</div>
</div>

<?php require BASE_PATH . "layouts/scripts.php";  ?>



</body>

</html>