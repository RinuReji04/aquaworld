 <?php
            session_start();
            unset($_SESSION['cusername']);
            session_destroy();
             header('Location:one.php');
            ?>