<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> Home Page</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
    <style>
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background: linear-gradient(to right, #3498db, #2c3e50);
            color: #fff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            overflow: hidden;
        }

        header {
            background-color: #34495e;
            color: #fff;
            padding: 20px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease-in-out;
        }

        header:hover {
            background-color: #2c3e50;
        }

        header h1 {
            margin: 0;
        }

        .header-options {
            display: flex;
            gap: 20px;
        }

        .header-options i {
            font-size: 20px;
            cursor: pointer;
            transition: color 0.3s ease-in-out;
        }

        .header-options i:hover {
            color: #3498db;
        }

        main {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            padding: 20px;
            flex: 1;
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

        .card {
            background-color: #2c3e50;
            color: #fff;
            border-radius: 8px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 10px;
            text-align: center;
            min-width: 300px;
            transition: transform 0.3s ease-in-out, background-color 0.3s ease-in-out;
        }

        .card:hover {
            transform: scale(1.05);
            background-color: #34495e;
        }

        footer {
            background-color: #2c3e50;
            color: #fff;
            text-align: center;
            padding: 10px;
            box-shadow: 0px -2px 5px rgba(0, 0, 0, 0.1);
            animation: slideInUp 1s ease-in-out;
        }

        @keyframes slideInUp {
            from {
                transform: translateY(100%);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .logout-btn {
            background-color: #e74c3c;
            color: #fff;
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s ease-in-out;
        }

        .logout-btn:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>

    <header>
        <h1> Dashboard</h1>
        <div class="header-options">
            <i class="fas fa-bell"></i>
            <i class="fas fa-envelope"></i>
            <i class="fas fa-cog"></i>
           <a href="clogout.php"><button class="logout-btn" onclick="logout()">Logout</button></a>
        </div>
    </header>

    <main>
        <div class="card">
            <h2>Welcome, !</h2>
            <p>This is your  home page. Customize and add content based on your needs.</p>
        </div>

        <div class="card">
            <h2>Manage Users</h2>
            <p>View and manage user accounts and permissions.</p>
        </div>

        <div class="card">
            <h2>Settings</h2>
            <p>Configure and customize the system settings.</p>
        </div>
    </main>

    <footer>
        <p>&copy; 2023  Dashboard</p>
    </footer>
</body>
</html>