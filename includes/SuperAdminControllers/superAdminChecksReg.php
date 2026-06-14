<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../../config/config.php"; 

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../../authentication/superAdminlogin.php");
    exit;
}

$superAdminId = $_SESSION['admin_id'];

//check if superadmin is logged in
$stmt = $dbconnection->prepare("SELECT * FROM superadmins WHERE id = :id LIMIT 1");
$stmt->execute([":id" => $superAdminId]);
$superAdmin = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$superAdmin) {
    die("Restricted");
}

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalInstructors = $dbconnection->query("SELECT COUNT(*) FROM admins")->fetchColumn();


?>