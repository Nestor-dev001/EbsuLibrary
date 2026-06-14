<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "../config/config.php";

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../authentication/lecturerlogin.php");
    exit;
}

include '../includes/adminAuth/RegisterController.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Mono:ital,wght@0,100..700;1,100..700&family=Roboto:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet" />
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>

    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
    <title>EBSU|| Attendance Management System</title>

    <style>
        :root {
            --bg-color: #f7f8fa;
            --primary-color: #11C888;
            --text-color: #111;
            --card-color: #fff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --radius: 12px;
            --font-one: 'Roboto Mono', monospace;
            --font-two: 'Roboto', sans-serif;
            --font-three: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--font-three);
        }

        body {
            background: var(--bg-color);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background: var(--card-color);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 25px;
            text-align: center;
        }

        .logo-section img {
            width: 80px;
            margin-bottom: 15px;
        }

        .logo-section h2 {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .logo-section h3 {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 10px;
        }

        .logo-section p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 20px;
        }

        label {
            font-weight: 500;
            font-size: 0.95rem;
            display: block;
            margin-bottom: 6px;
            text-align: left;
        }

        input,
        select {
            width: 100%;
            padding: 8px 12px;
            border-radius: var(--radius);
            border: 1px solid var(--primary-color);
            margin-bottom: 15px;
            font-size: 15px;
            outline: none;
        }

        input:focus,
        select:focus {
            border-color: var(--primary-color);
        }

        input[type="file"] {
            padding: 0;
            cursor: pointer;
        }

        input[type="file"]::-webkit-file-upload-button {
            color: var(--textcolor);
            border: none;
            background: #f5f5f5ff;
            padding: 10px;
            font-size: 14px;
            font-family: "Poppins", sans-serif;
        }

        .department {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .faculty-input {
            flex: 1 1 45%;
            display: flex;
            flex-direction: column;
        }

        button {
            width: 100%;
            padding: 8px 12px;
            background: var(--primary-color);
            color: #fff;
            border: none;
            border-radius: var(--radius);
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            margin-bottom: 15px;
            transition: 0.3s;
        }

        button:hover {
            background: #0fae72;
        }

        .link {
            display: flex;
            justify-content: space-between;
            gap: 10px;
            font-size: 0.9rem;
        }

        .link a {
            text-decoration: none;
            color: var(--primary-color);
            transition: 0.3s;
        }

        .link a:hover {
            color: var(--primary-color);
        }

        footer {
            margin-top: 20px;
            font-size: 0.8rem;
            color: #777;
        }

        /* ========== RESPONSIVE DESIGN ========== */
        @media (max-width: 480px) {

            body {
                padding: 0;
            }

            .container {
                padding: 20px 15px;
            }

            .department {
                flex-direction: column;
            }

            .faculty-input {
                flex: 1 1 100%;
            }

            .logo-section h2 {
                font-size: 1.5rem;
            }

            .logo-section h3 {
                font-size: 1rem;
            }

            input,
            select,
            button {
                font-size: 0.95rem;
                padding: 10px;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        <div class="login-card">
            <div class="logo-section">
                <div class="logo">
                    <img src="./logo.png" alt="">
                </div>
                <h2>EBSU Digital Shelf</h2>
                <h3>Lecturer Registration</h3>
                <p>Please fill out the form below to create your account.</p>
            </div>

            <form method="POST" enctype="multipart/form-data">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="username" placeholder="Enter your full name" required />
                <input type="file" id="profile_image" name="profile_image" required />

                <div class="department">
                    <div class="faculty-input">
                        <label for="matric">Lecturer ID</label>
                        <input type="text" id="ID" name="lecturer_id" placeholder="Enter your staff ID" required />
                    </div>

                    <div class="faculty-input">
                        <label for="phone">Course</label>
                        <input type="text" id="course" name="course" placeholder="Enter your course" required>
                    </div>
                </div>

                <div class="department">
                    <div class="faculty-input">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email address" required />
                    </div>

                    <div class="faculty-input">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">--Select gender--</option>
                            <option value="male">Male</option>
                            <option value="female">Female</option>
                        </select>
                    </div>
                </div>

                <div class="department">
                    <div class="faculty-input">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required />
                    </div>

                    <div class="faculty-input">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" name="confirmPassword" id="confirm-password" placeholder="Confirm your password" required />
                    </div>
                </div>

                <button type="submit" name="submit">Register</button>
                <div class="link">
                    <p class="#">Done: <a href="../view/superAdmin/instructors.php"> Return</a></p>
                </div>
            </form>
        </div>

        <footer class="footer">
            <p>&copy; 2025 Ebonyi State University || Digital Shelf System</p>
        </footer>
    </div>



    <script>

    </script>


</body>

</html>