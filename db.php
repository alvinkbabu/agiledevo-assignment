<?php
$host = "localhost";
$username = "u951294076_worktst2";
$password = "6?CrzqGf!";
$dbname = "u951294076_worktst2_db";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
