<?php
require('connect.php');
if(!empty($_POST))
{
	$cname=$_POST['cname'];
	$uname=$_POST['username'];
$pass=$_POST['password'];
$caddress=$_POST['caddress'];
$email=$_POST['email'];
$dist=$_POST['district'];
$phno=$_POST['pnumber'];

	$q="insert into customer(cname,cusername,cpassword,cemail,cadress,cphoneno,district_id) values('$cname','$uname','$pass','$email','$caddress','$phno',$dist)";
			mysqli_query($con,$q)or die("wrong query");
			header("location:sreg.php?added=1");
}
else
{
	header("location:sreg.php?not=1");
}
?>