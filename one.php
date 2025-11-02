<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Links to Windows</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            background-color: #333;
        }

        h1 {
            color: #fff;
        }

        .link-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 20px;
        }

        .link-card {
            margin: 10px;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .link {
            display: block;
            text-decoration: none;
            padding: 20px;
            background-color: #4caf50;
            color: white;
            text-align: center;
            transition: background-color 0.3s ease-in-out;
        }

        .link:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>
    <h1>AQUA WORLD</h1>

    <div class="link-container">
        <div class="link-card">
            <a href="alogin.php" class="link" target="_blank">
                ADMIN
            </a>
        </div>

        <div class="link-card">
            <a href="slogin.php" class="link" target="_blank">
                SHOP OWNER
            </a>
        </div>

        <div class="link-card">
            <a href="clogin.php" class="link" target="_blank">
                CUSTOMER
            </a>
        </div>
    </div>
</body>
</html>