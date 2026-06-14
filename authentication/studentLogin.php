<?php
include '../includes/LoginController.php';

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

    <!-- <link rel="stylesheet" href="./index.css"> -->

    <!--================ START OF CSS STYLES ================-->
    <style>
        :root {
            --bg-color: #f7f8fa;
            --primary-color: #172757;
            --text-color: #111;
            --card-color: #fff;
            --input-border-color: #11C888;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            --radius: 7px;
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
            max-width: 400px;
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
            color: var(--input-border-color);
            margin-bottom: 5px;
        }

        .logo-section h3 {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 20px;
        }


        .logo-section p {
            font-size: 0.9rem;
            color: #666;
            margin-bottom: 20px;
        }


        label {
            font-weight: 600;
            font-size: 0.95rem;
            display: block;
            margin-bottom: 6px;
            text-align: left;
        }

        input {
            width: 100%;
            padding: 8px 12px;
            border-radius: var(--radius);
            border: 1px solid var(--input-border-color);
            margin-bottom: 15px;
            font-size: 15px;
            outline: none;
        }

        button {
            width: 100%;
            padding: 8px 12px;
            background: var(--input-border-color);
            color: #fff;
            font-size: 1rem;
            font-weight: 600;
            border: none;
            border-radius: var(--radius);
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #0fae72;
        }

        .link {
            display: flex;
            justify-content: space-between;
            margin-top: 10px;
            font-size: 0.9rem;
        }

        .link a {
            text-decoration: none;
            color: var(--input-border-color);
            transition: 0.3s;
        }

        .link a:hover {
            color: #0fae72 ;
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
                display: flex;
                flex-direction: column;
                justify-content: center;
                height: 100vh;
            }

            .logo-section h2 {
                font-size: 1.5rem;
            }

            .logo-section h3 {
                font-size: 1rem;
            }

            input,
            button {
                font-size: 0.95rem;
                padding: 10px;
            }
        }
    </style>


    <!--================ END OF CSS STYLES ================-->

</head>

<!-- =================== START OF HTML ===================-->

<body>
    <div class="container">

        <div class="login-card">
            <div class="logo-section">
                <!-- <div class="logo">
                    <img src="./logo.png" alt="">
                </div> -->
                <h2>EBSU Digital Shelf</h2>
                <h3>Student Login Form</h3>
                <p>Kindly Login to access your dashboard.</p>
            </div>


            <form method="POST" enctype="multipart/form-data">
                <label for="">Email</label>
                <input type="email" id="email" name="email" placeholder="Enter your email address">

                <label for="">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your Password">

                <button type="submit" name="submit">Login</button>

                <div class="link">
                    <a href="#" class="forget">Forget Password?</a>
                    <p>Create account: <a href="./studentRegister.php" class="register">Register</a></p>
                </div>
            </form>

        </div>

        <footer>
            <p>&copy; 2025 Ebonyi State University || Digital Shelf</p>
        </footer>
    </div>

</body>

</html>

<!-- =================== END OF HTML ===================-->