<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form inputs
    $ward_name = $_POST['ward_name'];
    $head_of_house = $_POST['head_of_house'];
    $your_name = $_POST['your_name'];
    $relationship = $_POST['relationship'];
    $address = $_POST['address'];
    $phone = $_POST['phone'];
    $dob = $_POST['dob'];
    $baptism_dob = $_POST['baptism_dob'] ?? null;
    $education = $_POST['education'];
    $marriage_dob = $_POST['marriage_dob'] ?? null;
    $job = $_POST['job'];
    $blood_group = $_POST['blood_group'];

    // Handle photo upload (if provided)
    $photo = ""; // Default to an empty string if no photo is uploaded
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        // Ensure the "uploads" directory exists
        $uploads_dir = 'uploads/';
        if (!is_dir($uploads_dir)) {
            mkdir($uploads_dir, 0777, true);
        }

        $photo = $uploads_dir . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], $photo);
    }

    // Prepare the SQL query
    $stmt = $conn->prepare("INSERT INTO records (ward_name, head_of_house, your_name, relationship, address, phone, dob, baptism_dob, education, marriage_dob, job, blood_group, photo)
                            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
        "sssssssssssss",
        $ward_name,
        $head_of_house,
        $your_name,
        $relationship,
        $address,
        $phone,
        $dob,
        $baptism_dob,
        $education,
        $marriage_dob,
        $job,
        $blood_group,
        $photo
    );

    // Execute and check for errors
    if ($stmt->execute()) {
        echo "Data submitted successfully!";
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and database connection
    $stmt->close();
    $conn->close();
}
?>
