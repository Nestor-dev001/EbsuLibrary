<?php
include "../config/config.php";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $course = trim($_POST['course']);
    $pass = trim($_POST['password']);
    $lecturer_id = trim($_POST['lecturer_id']);
    // $department = trim($_POST['department']);
    $gender = trim($_POST['gender']);

    if ($username == "" || $email == "" || $course == "" || $pass == "") {
        echo "Inputs are empty";
    } else {

        $loginInstruction = $dbconnection->prepare("SELECT * FROM admins WHERE email = :email");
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
                INSERT INTO admins 
                (username, email, pass, course, profile_image, lecturer_id, gender)
                VALUES 
                (:username, :email, :pass, :course, :profile_image, :lecturer_id, :gender)
            ");

            $insertUser->execute([
                ":username" => $username,
                ":email" => $email,
                ":pass" => password_hash($pass, PASSWORD_DEFAULT),
                ":course" => $course,
                ":profile_image" => $profileImage,
                ":lecturer_id" => $lecturer_id,
                ":gender" => $gender
               
            ]);

            echo "Registered successfully";

            header("Location: ../authentication/lecturerlogin.php");
            exit;
        }
    }
}
