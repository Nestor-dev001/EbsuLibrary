<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../config/config.php';
include '../includes/SearchController.php';
include '../includes/RegisterController.php';
// include '../includes/LoginController.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../authentication/studentLogin.php");
    exit;
}

$studentId = $_SESSION['student_id'];

$stmt = $dbconnection->prepare("SELECT * FROM students WHERE id = :id LIMIT 1");
$stmt->execute([":id" => $studentId]);
$student = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$student) {
    echo "User not found.";
    exit;
}

if ($student['status'] === 'blocked') {
    session_unset();
    session_destroy();
    echo "Your account has been blocked. Access denied";
    exit;
}
