<?php
session_start();
include '../../config/config.php';

if (!isset($_SESSION['lecturer_id'])) {
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

if(!isset($_POST['id'], $_POST['status'])){
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

$id = intval($_POST['id']);
$status = $_POST['status'] === 'blocked' ? 'blocked' : 'active';

$stmt = $dbconnection->prepare("UPDATE students SET status = :status WHERE id = :id");
$success = $stmt->execute([':status' => $status, ':id' => $id]);

echo json_encode(['success' => $success]);
?>
