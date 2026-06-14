<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include "../../config/config.php";


if (!isset($_SESSION['lecturer_id'])) {
    header("Location: ../../authentication/lecturerlogin.php");
    exit;
}

$lecturerId = $_SESSION['lecturer_id'];

//check if an admin is logged in
$stmt = $dbconnection->prepare("SELECT * FROM admins WHERE id = :id LIMIT 1");
$stmt->execute([":id" => $lecturerId]);
$lecturer = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$lecturer) {
    die("Lecturer not found.");
}
if ($lecturer['status'] === 'blocked') {
    session_unset();
    session_destroy();
    echo "Your account has been blocked. Access denied";
    exit;
}

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalInstructors = $dbconnection->query("SELECT COUNT(*) FROM admins")->fetchColumn();
