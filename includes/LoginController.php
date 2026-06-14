<?php
session_start();
include "../config/config.php"; 

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email == "" || $password == "") {
        echo "Inputs are empty.";
        exit;
    }

    $query = $dbconnection->prepare("SELECT * FROM students WHERE email = :email LIMIT 1");
    $query->execute([":email" => $email]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['pass'])) {

        // check if student is blocked
        if ($user['status'] === 'blocked') {
            echo "Your account has been blocked. Contact the admin";
            exit;
        }

        // set session for allactive users
        $_SESSION['student_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['stuClass'] = $user['stuClass'];
        $_SESSION['profile_image'] = $user['profile_image'];
        $_SESSION['faculty'] = $user['faculty'];
        $_SESSION['department'] = $user['department'];
        $_SESSION['level'] = $user['level'];
        $_SESSION['matric'] = $user['matric'];

        header("Location: ../view/studentdashboard.php");
        exit;
    } else {
        echo "Invalid email or password.";
    }
}
?>
