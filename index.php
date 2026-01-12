<?php
// Database credentials
$host = "localhost";
$username = "u951294076_worktst2";
$password = "6?CrzqGf!";
$dbname = "u951294076_worktst2_db";

// Create a connection to the database
try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Query to count the number of people registered
    $query = "SELECT COUNT(your_name) AS total FROM records";
    $stmt = $pdo->prepare($query);
    $stmt->execute();
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    $count = $row['total']; // The total number of people registered
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    $count = 0;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>St. George Aduputty Church Parish Directory 2025</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .top-nav {
            background-color: rgba(51, 51, 51, 0.9);
            padding: 1rem;
            position: fixed;
            width: 100%;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-menu {
            display: flex;
            gap: 2rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            text-transform: uppercase;
            font-size: 0.9rem;
        }

        /* 🔥 Fix: Ensure hamburger menu is always visible */
        .mobile-menu {
            display: none;
            font-size: 2rem;
            cursor: pointer;
            color: white;
            background: none;
            border: none;
            padding: 0.5rem;
        }

        @media (max-width: 768px) {
            .nav-menu {
                display: none;
                flex-direction: column;
                position: absolute;
                top: 60px;
                left: 0;
                width: 100%;
                background-color: rgba(51, 51, 51, 0.9);
                text-align: center;
                padding: 1rem 0;
            }

            .nav-menu.active {
                display: flex;
            }

            /* 🔥 Fix: Ensure the hamburger menu is always visible */
            .mobile-menu {
                display: block;
            }

            .nav-menu a {
                padding: 10px;
                display: block;
                width: 100%;
            }
        }

        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
                        url('https://images.pexels.com/photos/3978594/pexels-photo-3978594.jpeg');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: flex-end;
            padding: 4rem 2rem;
            position: relative;
        }

        .hero-content {
            max-width: 1200px;
            width: 100%;
            color: white;
            padding-bottom: 10%;
        }

        .hero-content h1 {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .countdown-box {
            background-color: rgba(0, 0, 0, 0.5);
            padding: 1rem 2rem;
            border-radius: 10px;
            text-align: center;
            color: white;
            font-size: 1.2rem;
            position: absolute;
            top: 20%;
            right: 2rem;
            z-index: 100;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.3);
            transition: background-color 0.3s ease;
        }

        .countdown-box:hover {
            background-color: rgba(0, 0, 0, 0.7);
        }

        @media (max-width: 768px) {
            .hero-content h1 {
                font-size: 2.5rem;
            }
        }
    </style>
</head>
<body>

    <nav class="top-nav">
        <button class="mobile-menu" onclick="toggleMenu()">☰</button>
        <div class="nav-menu">
            <a href="index.php">Home</a>
            <a href="about.html">About</a>
            <a href="admin.php">Admin</a>
            <a href="login.php">Register</a>
            <a href="contact.html">Contact</a>
        </div>
    </nav>

    <section class="hero">
        <div class="hero-content">
            <h1>Welcome to Aduputty Church</h1>
            <div class="countdown-box">
                <p>Number of People Registered: <span id="countdown-number"><?php echo $count; ?></span></p>
            </div>
        </div>
    </section>

    <script>
        function toggleMenu() {
            document.querySelector('.nav-menu').classList.toggle('active');
        }
    </script>

</body>
</html>
