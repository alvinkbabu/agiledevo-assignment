<?php
include 'db.php';
require __DIR__ . '/vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header("Location: adminlogin.php");
    exit;
}

$ward_name = isset($_GET['ward']) ? $_GET['ward'] : '';
if (empty($ward_name)) {
    echo "No ward selected.";
    exit;
}

// Fetch all records for the given ward
$stmt = $conn->prepare("SELECT * FROM records WHERE ward_name = ? ORDER BY head_of_house");
$stmt->bind_param("s", $ward_name);
$stmt->execute();
$result = $stmt->get_result();

// Check if there are records to export
if ($result->num_rows == 0) {
    echo "No records available to export.";
    exit;
}

// Create Excel file using PhpSpreadsheet
$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();

// Add headers
$headers = [
    'Head of House', 
    'Your Name', 
    'Relationship', 
    'Address', 
    'Phone', 
    'DOB', 
    'Baptism DOB', 
    'Education', 
    'Marriage DOB', 
    'Job', 
    'Blood Group', 
    'Photo'
];

// Set headers in the first row
foreach ($headers as $idx => $header) {
    $col = chr(65 + $idx); // Convert number to letter (A, B, C, etc.)
    $sheet->setCellValue($col . '1', $header);
    $sheet->getStyle($col . '1')->getFont()->setBold(true); // Make header bold
}

// Add data and embed images
$row = 2;
$imageColumn = chr(65 + count($headers) - 1); // Column for images
while ($data = $result->fetch_assoc()) {
    $col = 'A';
    $sheet->setCellValue($col++ . $row, $data['head_of_house']);
    $sheet->setCellValue($col++ . $row, $data['your_name']);
    $sheet->setCellValue($col++ . $row, $data['relationship']);
    $sheet->setCellValue($col++ . $row, $data['address']);
    $sheet->setCellValue($col++ . $row, $data['phone']);
    $sheet->setCellValue($col++ . $row, $data['dob']);
    $sheet->setCellValue($col++ . $row, $data['baptism_dob']);
    $sheet->setCellValue($col++ . $row, $data['education']);
    $sheet->setCellValue($col++ . $row, $data['marriage_dob']);
    $sheet->setCellValue($col++ . $row, $data['job']);
    $sheet->setCellValue($col++ . $row, $data['blood_group']);

    // Embed the photo
    $photoPath = $data['photo']; // Assuming the 'photo' field contains the image file path
    if (!empty($photoPath) && file_exists($photoPath)) {
        $drawing = new Drawing();
        $drawing->setPath($photoPath);
        $drawing->setHeight(60); // Adjust height
        $drawing->setCoordinates($imageColumn . $row); // Set cell
        $drawing->setOffsetX(5); // Small padding from the left
        $drawing->setOffsetY(5); // Small padding from the top
        $drawing->setWorksheet($sheet);

        // Increase row height to fit the image
        $sheet->getRowDimension($row)->setRowHeight(50);
    }

    $row++;
}

// Adjust column widths automatically
foreach (range('A', $imageColumn) as $col) {
    $sheet->getColumnDimension($col)->setAutoSize(true);
}

// Set headers for download
header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment;filename="' . urlencode($ward_name) . '_records.xlsx"');
header('Cache-Control: max-age=0');

// Generate Excel file
$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;
?>
