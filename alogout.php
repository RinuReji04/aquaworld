 <?php
 session_start();
 unset($_SESSION['ausername']);
 session_destroy();
 header('Location:one.php');
 exit;
 ?>