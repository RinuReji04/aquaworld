<?php
	session_start();
	require('connect.php');
	if(!empty($_POST))
	{
			$username=$_POST['username'];
			$q="select * from tbl_admin where admin_username='$username'";
			$res=mysqli_query($con,$q) or die("wrong query");
			$row=mysqli_fetch_assoc($res);
			if(!empty($row))
			{
					if($_POST['password']!=$row['admin_password'])
					{
						header("location:alogin.php?pwd=1");
					}
					else
					{
						$_SESSION=array();
						$_SESSION['ausername']=$row['admin_username'];
						header('location:amenu.php');
					}
			}
			else
			{
				header("location:alogin.php?usr=1");
			}
	}
?>