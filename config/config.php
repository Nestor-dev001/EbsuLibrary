<?php
$host = "localhost";
$dbname = "ebsulibrarydb";
$username = "root";
$password = "";

try {
    $dbconnection = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $dbconnection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}