<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>District Form</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(to right, #ff7e5f, #feb47b);
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
        }

        form {
            background-color: #fff;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            width: 100%;
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            color: #333;
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin: 20px 0 10px;
            color: #555;
            font-size: 1.2em;
        }

        input {
            width: calc(100% - 20px);
            padding: 15px;
            margin-bottom: 20px;
            box-sizing: border-box;
            border: 2px solid #ccc;
            border-radius: 25px;
            transition: border-color 0.3s, box-shadow 0.3s;
            font-size: 1em;
        }

        input:focus {
            border-color: #4CAF50;
            box-shadow: 0 0 10px rgba(76, 175, 80, 0.6);
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: #fff;
            cursor: pointer;
            border: none;
            border-radius: 25px;
            padding: 15px 30px;
            font-size: 1.2em;
            transition: background-color 0.3s;
        }
         nav {
            background-color: #555;
            padding: 10px;
            color: #fff;
            text-align: justify;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }
           nav a {
            text-align: top;
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            border-bottom: 2px solid #fff;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }
    </style>
</head>
<body>
  <nav>
        <a href="amenu.php">Home</a>
 </nav>
    <form action="" method="post" enctype="multipart/form-data">
        <h2>District Form</h2>

        <!-- Username Input -->
        <label for="districtname">District name:</label>
        <input type="text" id="districtname" name="districtname" required>

        <!-- Submit Button -->
        <input type="submit" value="add">
    </form>

</body>
</html>
<?php
require('connect.php');
if(!empty($_POST))
{
    $dname=$_POST['districtname'];
    $q="insert into tbl_district(district_name) values('$dname')";
            mysqli_query($con,$q)or die("wrong query");
}
?>