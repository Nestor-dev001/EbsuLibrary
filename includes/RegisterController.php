<?php
include "../config/config.php";

if (isset($_POST['submit'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $stuClass = trim($_POST['stuClass']);
    $pass = trim($_POST['password']);
    $faculty = trim($_POST['faculty']);
    $department = trim($_POST['department']);
    $level = trim($_POST['level']);
    $matric = trim($_POST['matric']);

    if ($username == "" || $email == "" || $stuClass == "" || $pass == "") {
        echo "Inputs are empty";
    } else {

        $loginInstruction = $dbconnection->prepare("SELECT * FROM students WHERE email = :email");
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
                    $profileImage = "/ebsuLibrary/uploads/" . $fileName;
                }
            } else {
                $profileImage = "https://img.freepik.com/premium-photo/3d-illustration-cartoon-business-man-character-avatar-profile_1183071-397.jpg";
            }

       

            $insertUser = $dbconnection->prepare("
                INSERT INTO students 
                (username, email, pass, stuClass, profile_image, faculty, department, level, matric)
                VALUES 
                (:username, :email, :pass, :stuClass, :profile_image, :faculty, :department, :level, :matric)
            ");

            $insertUser->execute([
                ":username" => $username,
                ":email" => $email,
                ":pass" => password_hash($pass, PASSWORD_DEFAULT),
                ":stuClass" => $stuClass,
                ":profile_image" => $profileImage,
                ":faculty" => $faculty,
                ":department" => $department,
                ":level" => $level,
                ":matric" => $matric,
            ]);

            echo "Registered successfully";

            header("Location: ../authentication/studentLogin.php");
            exit;
        }
    }
}
?>


