<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Home Page</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }

        header {
            background-color: #333;
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }

        nav {
            background-color: #555;
            padding: 10px;
            color: #fff;
            text-align: center;
            box-shadow: 0px 2px 5px rgba(0, 0, 0, 0.1);
        }

        nav a {
            color: #fff;
            text-decoration: none;
            margin: 0 15px;
            font-weight: bold;
        }

        nav a:hover {
            border-bottom: 2px solid #fff;
        }

        section {
            padding: 40px;
            text-align: center;
        }

        section h2 {
            color: #333;
            font-size: 28px;
        }

        section p {
            font-size: 18px;
            line-height: 1.6;
        }

        footer {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 10px;
            position: fixed;
            bottom: 0;
            width: 100%;
            box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <header>
        <h1>AQUA WORLD</h1>
    </header>

    <nav>
        <a href="amenu.php">Home</a>
        <a href="anotification.php">NOTIFICATION</a>
        <a href="alogout.php">LOGOUT</a>
    </nav>

    <section>
        <h2>Welcome, Admin!</h2>
    </section>
       <nav>  <a href="adistrict.php">Add district</a> </nav>

    <footer>
       <p>&copy; 2023 Admin Dashboard</p>
    </footer>

</body>
</html>