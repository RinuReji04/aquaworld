<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Page</title>
  <style > 
    body {
    font-family: 'Arial', sans-serif;
    background-color: #f5f5f5;
    margin: 0;
    padding: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    height: 150vh;
}

.container {
    background-color: #fff;
    border-radius: 10px;
    box-shadow: 0 0 20px rgba(0, 0, 0, 0.1);
    max-width: 400px;
    width: 100%;
    text-align: center;
    animation: fadeIn 0.8s ease-in-out;
    padding: 20px;
    box-sizing: border-box;
}

h1 {
    color: #000;
}

.form-group {
    margin-bottom: 20px;
}

label {
    display: block;
    margin-bottom: 5px;
    color: #555;
    font-size: 1.2em;
    text-align: left;
}

input,
select {
    width: calc(100% - 20px);
    padding: 10px;
    box-sizing: border-box;
    border: 1px solid #ccc;
    border-radius: 5px;
    transition: border-color 0.3s, transform 0.3s;
}

input:focus,
select:focus {
    border-color: #4CAF50;
    transform: scale(1.02);
}

input[type="submit"] {
    background-color: #4CAF50;
    color: #fff;
    cursor: pointer;
    border: none;
    border-radius: 5px;
    padding: 10px 20px;
    font-size: 1.2em;
    transition: background-color 0.3s, color 0.3s, box-shadow 0.3s, transform 0.3s;
}

input[type="submit"]:hover {
    background-color: #45a049;
    color: #fff;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
    transform: scale(1.05);
}

a {
    text-decoration: none;
    color: #3498db;
    transition: color 0.3s;
}

a:hover {
    color: #217dbb;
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
    <div class="container">
        <h1>Registration Form</h1>
        <form action="sregistrationprocess.php" method="post" enctype="multipart/form-data">
            <div class="form-group">

                <label for="shopename">Shop Name:</label>
                <input type="text" id="shopename" name="shopename" required>
            </div>

            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>

            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="form-group">
                <label for="Location">Location:</label>
                <input type="text" id="Location" name="Location" required>
            </div>

            <div class="form-group">
                <label for="district">District:</label>
                <select name="district">
                    <?php
                    require('connect.php');
                    $query = "select * from tbl_district ";
                    $res = mysqli_query($con, $query);
                    while ($row = mysqli_fetch_assoc($res)) {
                        echo "<option value='" . $row['district_id'] . "'>" . $row['district_name'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="licence_id">Licence ID:</label>
                <input type="text" id="licence_id" name="licence_id" required>
            </div>

            <div class="form-group">
                <label for="licence_pic">Licence Pic:</label>
                <input type="file" id="licence_pic" name="licence_pic" required>
            </div>

            <div class="form-group">
                <label for="sphno">Phone Number:</label>
                <input type="number" id="sphno" name="sphno" required>
            </div>

            <div class="form-group">
                <input type="submit" value="Register">
            </div>

            <p>Already have an account? <a href="slogin.php">Login</a></p>
        </form>
    </div>

    <?php
    if (isset($_GET['added'])) {
        echo '<br><br>';
        echo '<br><br><center>';
        echo '<i><b><font color="red" size="4">Added successfully.......</font>';
        echo '<br><br></center>';
    }
    if (isset($_GET['not'])) {
        echo '<i><b><font color="indigo" align="center" size="4">Please fill up.......</font>';
        echo '<br><br>';
    }
    if (isset($_GET['pass'])) {
        echo '<i><b><font color="indigo" align="center" size="4">Type the same password</font>';
        echo '<br><br>';
    }
    ?>
</body>
</html>