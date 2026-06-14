<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../../config/config.php';

$superAdminId = $_SESSION['admin_id'];

if (isset($_POST['save_changes']) && $superAdminId) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    $stmt = $dbconnection->prepare("SELECT profile_image FROM superadmins WHERE id = :id");
    $stmt->execute([':id' => $superAdminId]);
    $currentImage = $stmt->fetchColumn();

    $imagePath = $currentImage;

    if (!empty($_FILES['profile_image']['name'])) {
        $targetDir = "../../uploads/profile_images/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = basename($_FILES["profile_image"]["name"]);
        $newImg = uniqid() . "_" . $fileName;
        $targetFile = $targetDir . $newImg;

        if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {

            $imagePath = $targetFile;
            $_SESSION['profile_image'] = $imagePath;
        }
    }


    $stmt = $dbconnection->prepare("UPDATE superadmins SET username = :username, email = :email, profile_image = :profile_image WHERE id = :id");
    $stmt->execute([
        ":username" => $username,
        ":email" => $email,
        ":profile_image" => $imagePath,
        ":id" => $superAdminId
    ]);

    $_SESSION['username'] = $username;
    $_SESSION['email'] = $email;
}
