<?php
include "../config/config.php";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $pass = trim($_POST['password']);
    $admin_id = trim($_POST['admin_id']);

    if ($username == "" || $email == "" || $pass == "") {
        echo "Inputs are empty";
    } else {

        $loginInstruction = $dbconnection->prepare("SELECT * FROM superadmins WHERE email = :email");
        $loginInstruction->execute([":email" => $email]);

        if ($loginInstruction->rowCount() > 0) {
            echo "Email already exist";
        } else {
            $uploadDir = dirname(__DIR__) . "/uploads/";

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }

            $profileImage = null;
            if (!empty($_FILES['profile_image']['name'])) {
                $fileName = time() . "_" . basename($_FILES["profile_image"]["name"]);
                $targetFile = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFile)) {
                    $profileImage = "/ebsuLibrary/includes/uploads/" . $fileName;
                }
            } else {
                $profileImage = "https://img.freepik.com/premium-photo/3d-illustration-cartoon-business-man-character-avatar-profile_1183071-397.jpg";
            }



            $insertUser = $dbconnection->prepare("
                INSERT INTO superadmins 
                (username, email, pass, profile_image, admin_id)
                VALUES 
                (:username, :email, :pass, :profile_image, :admin_id)
            ");

            $insertUser->execute([
                ":username" => $username,
                ":email" => $email,
                ":pass" => password_hash($pass, PASSWORD_DEFAULT),
                ":profile_image" => $profileImage,
                ":admin_id" => $admin_id
               
            ]);

            echo "Registered successfully";

            header("Location: ../authentication/superAdminlogin.php");
            exit;
        }
    }
}
