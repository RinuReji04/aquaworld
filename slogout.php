 <?php
 session_start();
 unset($_SESSION['susername']);
 session_destroy();
 header('Location:one.php');
 exit;
 ?>