<!DOCTYPE html>
<html>
<head>
    <title></title>
</head>
<body>
<?php
        session_start();
        require('connect.php');
        if(isset($_GET['sid'])) 
        {
           $sid=$_GET['sid'];
            $q="select * from shop where shop_id='$sid'";
            $res=mysqli_query($con,$q) or die("wrong query");
            while($row=mysqli_fetch_assoc($res))
            {
                echo $row['sname'];
                echo $row['shop_id'];
                echo$row['lpick'];
                $i=$row['lpick'];?>
                <form action="" method="POST">
                    <img src="image/<?php echo $i?>"width="500" height="700">
                    <input type="submit" name="accept" value="Accept">
                </form>
                <?php
                 if(isset($_POST['accept'])) 
                 {
                    echo "$sid";
                    $q1="update shop set sstatus='available' where shop_id=$sid";
                     mysqli_query($con,$q1) or die("wrong query");
                     header("location:amenu.php?");
                 }
                
            }  

        
        }

    ?>
    </body>
</html>