<?php
session_start();
include "../config/config.php"; 

if (isset($_POST['submit'])) {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if ($email == "" || $password == "") {
        echo "inputs are empty.";
    } else {
        $query = $dbconnection->prepare("SELECT * FROM admins WHERE email = :email LIMIT 1");
        $query->execute([":email" => $email]);
        $user = $query->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['pass'])) {
            $_SESSION['lecturer_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['course'] = $user['course'];
            $_SESSION['profile_image'] = $user['profile_image'];
            // $_SESSION['lecturer_id'] = $user['lecturer_id'];
            // $_SESSION['department'] = $user['department'];
            $_SESSION['gender'] = $user['gender'];

            echo "Login successful";

            header("Location: ../view/adminpanel/admindashboard.php");
            exit;
        } else {
            echo "Invalid email or password.";
        }
    }
}
?>
