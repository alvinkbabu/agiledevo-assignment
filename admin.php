<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: adminlogin.php");
    exit;
}

// Fetch all unique wards
$result = $conn->query("SELECT DISTINCT ward_name FROM records ORDER BY ward_name");

$wards = [];
while ($row = $result->fetch_assoc()) {
    $wards[] = $row['ward_name'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grace Church</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        body {
            padding: 100px 2rem 2rem;
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
        }
        .ward-btn {
            display: block;
            width: 250px;
            padding: 10px;
            margin: 10px auto;
            background-color: #1e2937;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1.2rem;
        }
        .ward-btn:hover {
            background-color: #394a59;
        }
        .navbar {
            background-color: rgba(51, 51, 51, 0.9);
            padding: 1rem 2rem;
            position: fixed;
            width: 100vw;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            justify-content: flex-end;
            align-items: center;
        }
        .nav-menu a {
            color: white;
            text-decoration: none;
            font-size: 1rem;
            padding: 0.5rem 1rem;
            background: #ff4d4d;
            border-radius: 5px;
            transition: background 0.3s ease;
        }
        .nav-menu a:hover {
            background: #cc0000;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-menu">
            <a href="index.php">Logout</a>
        </div>
    </nav>

    <h2>Select a Ward</h2>
    <?php foreach ($wards as $ward) : ?>
        <a href="ward.php?ward=<?= urlencode($ward) ?>" class="ward-btn"><?= htmlspecialchars($ward) ?></a>
    <?php endforeach; ?>
</body>
</html>
