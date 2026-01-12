<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: adminlogin.php");
    exit;
}

$ward_name = isset($_GET['ward']) ? $_GET['ward'] : '';
if (empty($ward_name)) {
    header("Location: admin.php");
    exit;
}

// Pagination setup
$limit = 10; // Records per page
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Fetch ward data with pagination
$stmt = $conn->prepare("SELECT * FROM records WHERE ward_name = ? ORDER BY head_of_house LIMIT ?, ?");
$stmt->bind_param("sii", $ward_name, $offset, $limit);
$stmt->execute();
$result = $stmt->get_result();

// Get total record count for pagination (Secure Query)
$total_stmt = $conn->prepare("SELECT COUNT(*) AS count FROM records WHERE ward_name = ?");
$total_stmt->bind_param("s", $ward_name);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_records = $total_result->fetch_assoc()['count'];
$total_pages = ceil($total_records / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ward Data - <?= htmlspecialchars($ward_name) ?></title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }
        .container {
            padding: 100px 2rem 2rem;
            max-width: 1200px;
            margin: 0 auto;
            text-align: center;
        }
        h2 {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #1e2937;
            color: white;
        }
        .pagination {
            margin-top: 10px;
        }
        .pagination a {
            padding: 8px 12px;
            margin: 2px;
            text-decoration: none;
            background-color: #1e2937;
            color: white;
            border-radius: 5px;
        }
        .pagination a:hover {
            background-color: #394a59;
        }
        .btn {
            padding: 8px 12px;
            text-decoration: none;
            background-color: #1e2937;
            color: white;
            border-radius: 5px;
            display: inline-block;
            margin-top: 10px;
        }
        .btn:hover {
            background-color: #394a59;
        }
        .delete-btn {
            background-color: red;
            padding: 6px 10px;
            border-radius: 5px;
            color: white;
            text-decoration: none;
            margin-left: 10px;
        }
        .delete-btn:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Records for <?= htmlspecialchars($ward_name) ?></h2>
        <a href="admin.php" class="btn">Back to Wards</a>
        <a href="export.php?ward=<?= urlencode($ward_name) ?>" class="btn">Download as Excel</a>

        <table>
            <thead>
                <tr>
                    <th>Head of House</th>
                    <th>Your Name</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()) : ?>
                    <tr>
                        <td><?= htmlspecialchars($row['head_of_house']) ?></td>
                        <td><?= htmlspecialchars($row['your_name']) ?></td>
                        <td><?= htmlspecialchars($row['phone']) ?></td>
                        <td>
                           <a href="user.php?id=<?= $row['id'] ?>" class="btn">View / Edit</a>

                            <a href="delete.php?id=<?= $row['id'] ?>&ward=<?= urlencode($ward_name) ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this record?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++) : ?>
                <a href="ward.php?ward=<?= urlencode($ward_name) ?>&page=<?= $i ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    </div>
</body>
</html>
