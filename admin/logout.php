<?php
session_start();
session_unset();
session_destroy();

header("Location: /clink/admin/login.php");
exit;