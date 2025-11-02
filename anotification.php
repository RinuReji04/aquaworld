<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Display Example with Effects</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #333;
        }

        ul, ol {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin: 10px 0;
            padding: 20px;
            border-radius: 5px;
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, background-color 0.3s;
        }

        li:hover {
            transform: scale(1.05);
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Unordered List with Effects:</h2>
    <ul>
        <?php
        session_start();
        require('connect.php');
        $q="select * from shop where sstatus='unavailable'";
            $res=mysqli_query($con,$q) or die("wrong query");
            while($row=mysqli_fetch_assoc($res))
            {
        ?>
        <li><?php echo $row['sname'] ?> &nbsp<a href="accept.php?sid=<?php echo $row['shop_id']; ?>">Accept</a></li>
        <?php
    }
    ?>
    </ul>
</body>
</html>