<?php
include 'db.php';
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: adminlogin.php");
    exit;
}

$user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($user_id <= 0) {
    header("Location: admin.php");
    exit;
}

// Fetch user details
$stmt = $conn->prepare("SELECT * FROM records WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo "<script>alert('User not found'); window.location.href='admin.php';</script>";
    exit;
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $head_of_house = $_POST['head_of_house'];
    $your_name = $_POST['your_name'];
    $relationship = $_POST['relationship'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $baptism_dob = $_POST['baptism_dob'];
    $education = $_POST['education'];
    $marriage_dob = $_POST['marriage_dob'];
    $job = $_POST['job'];
    $blood_group = $_POST['blood_group'];

    // File upload handling
    if (!empty($_FILES['photo']['name'])) {
        $photo = $_FILES['photo'];
        $photo_name = time() . "_" . basename($photo['name']);
        $photo_path = "uploads/" . $photo_name;
        
        if (move_uploaded_file($photo['tmp_name'], $photo_path)) {
            $stmt = $conn->prepare("UPDATE records SET head_of_house=?, your_name=?, relationship=?, address=?, phone=?, dob=?, baptism_dob=?, education=?, marriage_dob=?, job=?, blood_group=?, photo=? WHERE id=?");
            $stmt->bind_param("ssssssssssssi", $head_of_house, $your_name, $relationship, $address, $phone, $dob, $baptism_dob, $education, $marriage_dob, $job, $blood_group, $photo_path, $user_id);
        }
    } else {
        $stmt = $conn->prepare("UPDATE records SET head_of_house=?, your_name=?, relationship=?, address=?, phone=?, dob=?, baptism_dob=?, education=?, marriage_dob=?, job=?, blood_group=? WHERE id=?");
        $stmt->bind_param("sssssssssssi", $head_of_house, $your_name, $relationship, $address, $phone, $dob, $baptism_dob, $education, $marriage_dob, $job, $blood_group, $user_id);
    }

    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully'); window.location.href='ward.php?ward=" . urlencode($user['ward_name']) . "';</script>";
    } else {
        echo "<script>alert('Update failed');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User - <?= htmlspecialchars($user['your_name']) ?></title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: Arial, sans-serif; }
        body { padding: 50px 2rem; max-width: 800px; margin: 0 auto; text-align: center; }
        form { display: flex; flex-direction: column; align-items: center; gap: 10px; }
        label { font-weight: bold; }
        input, select { padding: 8px; width: 100%; max-width: 400px; }
        .btn { padding: 8px 12px; text-decoration: none; background-color: #1e2937; color: white; border-radius: 5px; display: inline-block; margin-top: 10px; cursor: pointer; border: none; }
        .btn:hover { background-color: #394a59; }
        img { margin-top: 10px; border-radius: 10px; }
    </style>
</head>
<body>

    <h2>Edit User: <?= htmlspecialchars($user['your_name']) ?></h2>
    <form method="POST" enctype="multipart/form-data">
        <label>Head of Household:</label>
        <input type="text" name="head_of_house" value="<?= htmlspecialchars($user['head_of_house']) ?>" required>

        <label>Your Name:</label>
        <input type="text" name="your_name" value="<?= htmlspecialchars($user['your_name']) ?>" required>

        <label>Relationship:</label>
        <input type="text" name="relationship" value="<?= htmlspecialchars($user['relationship']) ?>">

        <label>Address:</label>
        <input type="text" name="address" value="<?= htmlspecialchars($user['address']) ?>">

        <label>Phone:</label>
        <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>" required>

        <label>Date of Birth:</label>
        <input type="date" name="dob" value="<?= htmlspecialchars($user['dob']) ?>">

        <label>Baptism Date:</label>
        <input type="date" name="baptism_dob" value="<?= htmlspecialchars($user['baptism_dob']) ?>">

        <label>Education:</label>
        <input type="text" name="education" value="<?= htmlspecialchars($user['education']) ?>">

        <label>Marriage Date:</label>
        <input type="date" name="marriage_dob" value="<?= htmlspecialchars($user['marriage_dob']) ?>">

        <label>Job:</label>
        <input type="text" name="job" value="<?= htmlspecialchars($user['job']) ?>">

        <label>Blood Group:</label>
        <select name="blood_group">
            <option value="A+" <?= ($user['blood_group'] == 'A+') ? 'selected' : '' ?>>A+</option>
            <option value="A-" <?= ($user['blood_group'] == 'A-') ? 'selected' : '' ?>>A-</option>
            <option value="B+" <?= ($user['blood_group'] == 'B+') ? 'selected' : '' ?>>B+</option>
            <option value="B-" <?= ($user['blood_group'] == 'B-') ? 'selected' : '' ?>>B-</option>
            <option value="O+" <?= ($user['blood_group'] == 'O+') ? 'selected' : '' ?>>O+</option>
            <option value="O-" <?= ($user['blood_group'] == 'O-') ? 'selected' : '' ?>>O-</option>
            <option value="AB+" <?= ($user['blood_group'] == 'AB+') ? 'selected' : '' ?>>AB+</option>
            <option value="AB-" <?= ($user['blood_group'] == 'AB-') ? 'selected' : '' ?>>AB-</option>
        </select>

        <label>Photo:</label>
        <input type="file" name="photo">
        <?php if ($user['photo']) : ?>
            <img src="<?= htmlspecialchars($user['photo']) ?>" alt="User Photo" width="200">
        <?php endif; ?>

        <button type="submit" class="btn">Update</button>
    </form>

    <a href="ward.php?ward=<?= urlencode($user['ward_name']) ?>" class="btn">Back</a>

</body>
</html>
