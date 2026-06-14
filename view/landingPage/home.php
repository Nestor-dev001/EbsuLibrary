<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Shelf</title>
    <link rel="stylesheet" href="itproject.css">
    <link rel="icon" type="image/x-icon" href="./assets/video/download.gif">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
        rel="stylesheet">

    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <link href='https://cdn.boxicons.com/fonts/basic/boxicons.min.css' rel='stylesheet'>
</head>

<body>
    <!-- ================nav-section-start================== -->
    <header>
        <div class="nav-wrapper">
            <div class="desktop-nav">
                <div class="mobile-nav sidebar" id="nav-mobile">
                    <div class="mobile-nvs">
                        <div class="logo"><img src="./assets/video/download.gif" alt=""></div>
                    </div>
                    <div class="nav-links-wrapper" id="links">
                        <div class="navigationLinks">
                            <li><a href="#home">Home</a></li>
                            <li><a href="#book">Books</a></li>
                            <li><a href="#">Stories</a></li>
                            <li><a href="#contact">Contact</a></li>
                        </div>

                        <nav id="button">
                            <button id="loginBtn" class="login-btn">Login</button>

                            <div id="loginDropdown" class="dropdown">
                                <a href="../../authentication/lecturerlogin.php">Login as Lecturer</a>
                                <a href="../../authentication/studentLogin.php">Login as Student</a>
                            </div>
                        </nav>
                    </div>
                    <div class="right-nav" id="right">
                        <!-- <nav id="button">
                            <button id="loginBtn" class="login-btn">Login</button>

                            <div id="loginDropdown" class="dropdown">
                                <a href="./lecturerlogin.html">Login as Lecturer</a>
                                <a href="./studentregistration.html">Login as Student</a>
                            </div>
                        </nav> -->
                        <div class="menuBar" id="menus">
                            <ion-icon style="color: white;" name="menu-outline"></ion-icon>
                        </div>
                    </div>
                </div>

            </div>
    </header>
    <!-- ================nav-section-end==================== -->

    <!-- ================hero-section-start==================== -->
    <div class="hero-section">
        <div class="hero-section-wrapper">
            <div class="video-content">
                <video autoplay muted loop playsinline poster="./assets/video/students-with-laptop-medium-shot.jpg"
                    class="bg-video" id="home">
                    <source src="./assets//video//bgvideos.mp4" type="video/mp4">
                </video>
                <div class="gradient-overlay"></div>
            </div>
            <div class="video-text-content">
                <div>
                    <p class="p-s">Learn smarter, not harder, access all your textbook and quizzez in one place.</p>
                    <h1 class="hero-header-text">A BETTER LEARNING JOURNEY FUTURE START HERE</h1>
                    <p>Bringing the library, classroom, and quiz hall, all to your fingertips.</p>
                </div>
            </div>
            <div class="hero-side-btn">
                <a href="../../authentication/studentRegister.php">GET STARTED</a>
                <a href="../../authentication/studentLogin.php">Log-In</a>
            </div>
        </div>
    </div>
    <!-- ================hero-section-end====================== -->

    <!-- ***********************home-sxection************************ -->
    <div class="home-section-start">
        <div class="home-container">
            <div class="home-section-wrapper" id="books">
                <div class="header-s">
                    <h1>COURSE CATERGORIES</h1>
                    <P>Our goal is to make learning resources available anytime, anywhere, bridging the gap between
                        students and knowledge.</P>
                    <div class="lines">
                        <hr>
                        <img src="./assets/video/download.gif" alt="">
                        <hr>
                    </div>
                </div>

                <div class="home-section-main-wrapper">
                    <div class="home-section-maincontent" id="book">
                        <div class="home-section-main">
                            <div class="icon"><ion-icon name="document-text-outline"></ion-icon></div>
                            <h2>📚Courses</h2>
                            <p>Say goodbye to searching endlessly for study materials!
                                Access all your course textbooks in one digital space organized by level, department,
                                and topic. Whether you’re revising or researching.</p>

                            <div class="btn-main">
                                <a href="../../authentication/studentLogin.php">View Courses</a>
                            </div>
                        </div>
                        <div class="home-section-main">
                            <div class="icon"><ion-icon name="logo-firebase"></ion-icon></div>
                            <h2>🅰️Assignment</h2>
                            <p>Stay on top of your tasks with a simple, structured assignment system.
                                View your upcoming submissions, upload completed work, and get feedback directly from
                                your instructors, no papers, no stress.</p>
                            <div class="btn-main">
                                <a href="../../authentication/studentLogin.php">Submit assignment</a>
                            </div>
                        </div>
                        <div class="home-section-main">
                            <div class="icon"><ion-icon name="cube-outline"></ion-icon></div>
                            <h2>⭕News</h2>
                            <p>Learning isn’t just about textbooks — it’s about inspiration too.
                                Dive into short educational and motivational stories that spark curiosity, creativity,
                                and confidence. Every story adds a little more meaning to your journey.</p>
                            <div class="btn-main">
                                <a href="../../authentication/studentLogin.php">Read Announcement</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ***********************home-section-end************************ -->

        <!-- ===================home-section-start================= -->
        <div class="home-section-sub">
            <div class="home-container" id="quiz">
                <h2 class="course">COURSES</h2>
                <div class="home-section-sub-wrapper">
                    <div class="home-sectionz">
                        <img src="./assets/video/system analysisand design.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 325B</h3>
                            <p>System analysis and design</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>
                    </div>

                    <div class="home-sectionz">
                        <img src="./assets/video/csc 204.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 204</h3>
                            <p>DBMS-Convert.</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>

                    </div>

                    <div class="home-sectionz">
                        <img src="./assets/video/csc216.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 204</h3>
                            <p>Foundation of programming.</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>

                    </div>
                    <div class="home-sectionz">
                        <img src="./assets/video/data structure and algorithm.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 333B</h3>
                            <p>Data structure and Algorithm.</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>

                    </div>
                    <div class="home-sectionz">
                        <img src="./assets/video/csc 231.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 231</h3>
                            <p>Algorithm and data.</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>
                    </div>
                    <div class="home-sectionz">
                        <img src="./assets/video/csc329.jpg" alt="">
                        <div class="ima-text">
                            <h3>CSC 329</h3>
                            <p>Introduction to Data.</p>
                        </div>
                        <div class="more">
                            <a href="../../authentication/studentLogin.php">See more....</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- ===================home-section-end================= -->
    </div>
    <!-- =======================footer-content========================== -->
    <footer>
        <div class="footer-wrapper" id="contact">
            <div class="home-container">

                <div class="footer-content">

                    <div class="footer-items">
                        <div class="footerAbout">
                            <h3>About Us</h3>
                            <hr class="ab">
                        </div>
                        <div class="we">
                            <p>We believe learning should be simple and engaging. That’s why we created a
                                platform where
                                students can find all their study materials, complete assignments, and test their
                                knowledge
                                through fun quizzes and inspiring stories.</p>
                        </div>
                    </div>

                    <div class="footer-item-wrapper">
                        <div class="footer-items">
                            <h3>Our Links</h3>
                            <hr>
                            <div class="footer-links">
                                <a href="#nav-mobile">Home</a>
                                <a href="#books">Books</a>
                                <a href="#contact">Contact</a>
                                <a href="">Stories</a>
                            </div>
                        </div>
                        <div class="footer-items">
                            <div class="footerContact">
                                <h3>Contact Us</h3>
                                <hr>
                            </div>

                            <div class="footer-links">
                                <div class="footer-linkss">
                                    <a href="https://wa.me/+2349042697024" target="_blank"><p><ion-icon name="logo-whatsapp"></ion-icon> +234 904 269 7024</p></a>
                                    <a href="tel:+2349030968510"><p><ion-icon name="call-outline"></ion-icon> +234 903 096 8510</p></a>
                                    <a href=""><p><ion-icon name="call-outline"></ion-icon>+234 816 076 6552</p></a>
                                    <a href="mailto:confy622@gmail.com" target="_blank"><p><ion-icon name="mail-outline"></ion-icon> Support@confy622</p></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="footer-line-footer">
            <div class="home-contain">
                <hr class="line">
                <div class="footer-line-text">
                    <p>&copy; 2025 EBSU Digital shelf for all your learning materials || Developed by
                        <span><a href="https://www.linkedin.com/feed/update/urn:li:ugcPost:7384151623176175619/"
                                target="_blank">Confidence
                                Mmesoma.</a></span>
                    </p>
                </div>

            </div>
        </div>
    </footer>
    <!-- =========================footer-section=========================== -->
    <script src="itproject.js"></script>
</body>

</html>