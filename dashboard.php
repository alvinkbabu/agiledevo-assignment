<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$username = "u951294076_worktst2";
$password = "6?CrzqGf!";
$dbname = "u951294076_worktst2_db";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

// Fetch number of unique wards
try {
    $wardQuery = $conn->query("SELECT COUNT(DISTINCT ward_name) as total_wards FROM records");
    $totalWards = $wardQuery->fetch(PDO::FETCH_ASSOC)['total_wards'];
} catch (PDOException $e) {
    die("Error fetching wards: " . $e->getMessage());
}

// Fetch number of people registered in each ward
try {
    $wardPeopleQuery = $conn->query("SELECT ward_name, COUNT(id) as total_people FROM records GROUP BY ward_name");
    $wardPeople = $wardPeopleQuery->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error fetching ward people: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Church Dashboard</title>
    <style>
        /* Global Styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
            line-height: 1.6;
        }

        /* Header */
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 1.8rem;
        }

        /* Dashboard Content */
        .dashboard {
            margin: 20px;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            text-align: center;
        }

        .dashboard h2 {
            font-size: 1.5rem;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        .dashboard p {
            font-size: 1.2rem;
            color: #555;
            margin: 10px 0;
        }

        .ward-info {
            margin-top: 20px;
            text-align: left;
        }

        .ward-info h3 {
            font-size: 1.3rem;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .ward-info p {
            font-size: 1.1rem;
            color: #555;
            margin: 5px 0;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard {
                margin: 10px;
                padding: 15px;
            }
            .dashboard h2 {
                font-size: 1.3rem;
            }
            .dashboard p {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>Church Dashboard</h1>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard">
        <!-- Total Wards Text -->
        <h2>Wards Information</h2>
        <p><?php echo "$totalWards wards have been created."; ?></p>

        <!-- Total Registered People Text -->
        <h2>Registration Information</h2>
        <div class="ward-info">
            <?php
            if (!empty($wardPeople)) {
                foreach ($wardPeople as $ward) {
                    echo "<h3>" . htmlspecialchars($ward['ward_name']) . "</h3>";
                    echo "<p>" . htmlspecialchars($ward['total_people']) . " people have registered.</p>";
                }
            } else {
                echo "<p>No data found.</p>";
            }
            ?>
        </div>
    </div>

</body>
</html>