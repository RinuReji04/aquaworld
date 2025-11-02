<?php
	session_start();
	require('connect.php');
	if(!empty($_POST))
	{
			$username=$_POST['username'];
			$q="select * from shop where suser='$username' and sstatus='available'";
			$res=mysqli_query($con,$q) or die("wrong query");
			$row=mysqli_fetch_assoc($res);
			if(!empty($row))
			{
					if($_POST['password']!=$row['spassword'])
					{
						header("location:slogin.php?pwd=1");
					}
					else
					{
						$_SESSION=array();
						$_SESSION['susername']=$row['suser'];
						header('location:smenu.php');
					}
			}
			else
			{
				header("location:slogin.php?usr=1");
			}
	}
?>