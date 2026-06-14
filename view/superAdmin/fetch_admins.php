<?php
session_start();
include '../../config/config.php';

if (!isset($_SESSION['admin_id'])) {
    echo json_encode([]);
    exit;
}

$stmt = $dbconnection->prepare("SELECT id, username, email, course, status FROM admins ORDER BY id DESC");
$stmt->execute();
$admins = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($admins);
?>
