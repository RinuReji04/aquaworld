<?php
	session_start();
	require('connect.php');
	if(!empty($_POST))
	{
			$username=$_POST['username'];
			$q="select * from customer where cusername='$username'";
			$res=mysqli_query($con,$q) or die("wrong query");
			$row=mysqli_fetch_assoc($res);
			if(!empty($row))
			{
					if($_POST['password']!=$row['cpassword'])
					{
						header("location:clogin.php?pwd=1");
					}
					else
					{
						$_SESSION=array();
						$_SESSION['cusername']=$row['cusername'];
						header('location:cmenu.php');
					}
			}
			else
			{
				header("location:clogin.php?usr=1");
			}
	}
?>