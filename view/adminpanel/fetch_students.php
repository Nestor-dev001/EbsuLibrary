<?php
session_start();
include '../../config/config.php';

if (!isset($_SESSION['lecturer_id'])) {
    echo json_encode([]);
    exit;
}

$stmt = $dbconnection->prepare("
    SELECT id, username, email, faculty, department, level, matric, status
    FROM students
    ORDER BY id DESC
");
$stmt->execute();
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($students);


?>
