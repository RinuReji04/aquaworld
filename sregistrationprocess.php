<?php
require('connect.php');
if(!empty($_POST))
{
	$sname=$_POST['shopename'];
	$uname=$_POST['username'];
$pass=$_POST['password'];
$cpass=$_POST['confirm_password'];
$loc=$_POST['Location'];
$email=$_POST['email'];
$lid=$_POST['licence_id'];
$lpic=$_FILES['licence_pic'];
$phno=$_POST['sphno'];
$district=$_POST['district'];
$target="image/";
$targetfile=$target.basename($_FILES["licence_pic"]["name"]);
$targetfilename=basename($_FILES["licence_pic"]["name"]);
if(move_uploaded_file($_FILES["licence_pic"]["tmp_name"],$targetfile))
{
	echo "sucess";
}
else
{
	echo "not";
}
if($pass==$cpass)
{
	$q="insert into Shop(sname,suser,spassword,semail,slocation,licenseid,lpick,sphone,district_id) values('$sname','$uname','$pass','$email','$loc','$lid','$targetfilename','$phno','$district')";
			mysqli_query($con,$q)or die("wrong query");
			header("location:sreg.php?added=1");
}
else
{
header("location:sreg.php?pass=1");
}
}
else
{
	header("location:sreg.php?not=1");
}
?>