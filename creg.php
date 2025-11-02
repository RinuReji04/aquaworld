<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: #1e1e1e;
            color: #000;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .registration-form {
            background-color: rgba(255, 255, 255, 0.9);
            border-radius: 8px;
            padding: 30px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.3);
            width: 300px;
            text-align: center;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .form-group {
            position: relative;
            margin-bottom: 20px;
        }

        .form-group label {
            font-size: 16px;
            display: block;
            margin-bottom: 8px;
            transition: transform 0.3s ease-in-out, font-size 0.3s ease-in-out;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            box-sizing: border-box;
            border: none;
            border-bottom: 2px solid #3498db;
            font-size: 16px;
            background: transparent;
            transition: border-color 0.3s ease-in-out;
        }

        .form-group input:focus {
            border-color: #2ecc71;
        }

        .form-group input:focus + label {
            transform: translateY(-20px);
            font-size: 14px;
            color: #3498db;
        }

        .submit-btn {
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            cursor: pointer;
            transition: background 0.3s ease-in-out, transform 0.3s ease-in-out;
        }

        .submit-btn:hover {
            background: linear-gradient(to left, #3498db, #2c3e50);
            transform: scale(1.05);
        }

        .background-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }

        .background-pattern img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            opacity: 0.1;
        }
    </style>
</head>
<body>

    <div class="background-pattern">
        <img src="https://source.unsplash.com/1920x1080/?abstract" alt="Background Pattern">
    </div>

    <div class="registration-form">
        <h2>Registration Form</h2>
        <form action="cregistrationprocess.php" method="post">
              <div class="form-group">
                <input type="text" id="cname" name="cname" required>
                <label for="cname">Name</label>
            </div>
            <div class="form-group">
                <input type="text" id="username" name="username" required>
                <label for="username">Username</label>
            </div>
             <div class="form-group">
                <input type="password" id="password" name="password" required>
                <label for="password">Password</label>
            </div>
            <div class="form-group">
                <input type="email" id="email" name="email" required>
                <label for="email">Email</label>
            </div>
           
            <div class="form-group">
                <input type="text" id="caddress" name="caddress" required>
                <label for="caddress">Address</label>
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
                <input type="text" id="pnumber" name="pnumber" required>
                <label for="pnumber">Phone numbr</label>
            </div>
            <button type="submit" class="submit-btn">Register</button>
          <br><br><a href="clogin.php">login</a>
        </form>
    </div>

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