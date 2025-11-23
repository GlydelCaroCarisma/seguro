<?php
session_start();
include 'conn.php';

if (!isset($_SESSION['farmer_id'])) {
    header("Location: ../html/login.html");
    exit();
}

if (isset($_POST['submit'])) {
    $farmer_id = $_SESSION['farmer_id'];
    $fullname = $_POST['fullname'];
    $crop_type = $_POST['crop_type'];
    $farm_location = $_POST['farm_location'];
    $farm_size = $_POST['farm_size'];
    $estimated_value = $_POST['estimated_value'];
    $remarks = $_POST['remarks'];
    $status = "Pending";
    $date_applied = date("Y-m-d H:i:s");

    // File upload
    $proof_file = $_FILES['proof_file']['name'];
    $target_dir = "uploads/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    $target_file = $target_dir . basename($proof_file);

    if (move_uploaded_file($_FILES["proof_file"]["tmp_name"], $target_file)) {
        $query = "INSERT INTO tb_insurance_applications 
            (farmer_id, fullname, crop_type, farm_location, farm_size, estimated_value, proof_file, remarks, status, date_applied)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($query);
        $stmt->bind_param("isssdsssss", $farmer_id, $fullname, $crop_type, $farm_location, $farm_size, $estimated_value, $proof_file, $remarks, $status, $date_applied);
        
        if ($stmt->execute()) {
            echo "<script>alert('Application submitted successfully!'); window.location='farmer_applications.php';</script>";
        } else {
            echo "<script>alert('Error submitting application.'); window.history.back();</script>";
        }
    } else {
        echo "<script>alert('File upload failed. Please try again.'); window.history.back();</script>";
    }
}
?>
 