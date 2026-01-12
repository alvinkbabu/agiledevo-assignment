<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: adminlogin.php");
    exit;
}

if (isset($_GET['id']) && isset($_GET['ward'])) {
    $id = (int) $_GET['id'];
    $ward_name = $_GET['ward'];

    // Secure delete query
    $stmt = $conn->prepare("DELETE FROM records WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['message'] = "Record deleted successfully!";
    } else {
        $_SESSION['message'] = "Error deleting record!";
    }

    $stmt->close();
    header("Location: ward.php?ward=" . urlencode($ward_name));
    exit;
} else {
    header("Location: admin.php");
    exit;
}
?>
