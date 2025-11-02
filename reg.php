<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
    <link rel="stylesheet" href="styles.css"> <!-- You can link a CSS file for styling here -->
</head>
<body>
    <h1>Registration Form</h1>

    <form action="registrationprocess.php" method="post" enctype="multipart/form-data"> <!-- Replace "submit_registration.php" with the actual endpoint where you handle the form submission -->
         <label for="Shopenamename">Shop name:</label>
        <input type="text" id="shopename" name="shopename" required><br>

        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br>

         <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br>

        <label for="confirm_password">Confirm Password:</label>
        <input type="password" id="confirm_password" name="confirm_password" required><br>

        <label for="Location">Location:</label>
        <input type="text" id="Location" name="Location" required><br>

        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br>

         <label for="licence_id">Licence id:</label>
        <input type="text" id="licence_id" name="licence_id" required><br>

           <label for="licence_pic">Licence pic:</label>
        <input type="file" id="licence_pic" name="licence_pic" required><br>

              <label for="sphno">Phone number:</label>
        <input type="number" id="sphno" name="sphno" required><br>


        <input type="submit" value="Register">


              <a href="login.php">Login</a>
    </form>
</body>
<?php
if(isset($_GET['added']))
        {
            echo '<br><br>';
            echo '<br><br><center>';
            echo '<i><b><font color="red" size="4">added successfully.......</font>';
            echo '<br><br></center>';
        }
            if(isset($_GET['not']))
        {
            echo  '<i><b><font color="indigo" align="center" size="4">please fill up.......</font>';
            echo '<br><br>';
        }
          if(isset($_GET['pass']))
        {
            echo  '<i><b><font color="indigo" align="center" size="4">type same password</font>';
            echo '<br><br>';
        }
?>
</html>