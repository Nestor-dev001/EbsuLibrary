<?php
include '../../config/config.php';

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Students Not Available</title>
    <style>
        .students-section {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
        }

        .container {
            max-width: 400px;
        }

        .students-section .container img {
            width: 250px;
            margin-bottom: 0;
        }

        .students-section .container h1 {
            font-size: 28px;
            margin-bottom: 10px;
            color: #587ee7ff;
        }

        .students-section .container p {
            font-size: 18px;
            color: #666;
        }

    </style>
</head>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="students-section">
                <div class="container">
                    <img src="../assets/studentSearch.gif" alt="">
                    <!-- <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt=""> -->
                    <h1>Oops!</h1>
                    <p>Students are not available at the moment.</p>
                </div>
            </section>
        </main>
    </div>
    <?php include './includes/scriptLink.php'; ?>
</body>