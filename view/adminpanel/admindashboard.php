<?php
include '../../includes/adminsCheck.php';

?>


<!DOCTYPE html>
<html lang="en">
    <?php include './includes/head.php'; ?>

<body>
    <div class="dashboard">
        <!------------------------ SIDEBAR ------------------------------------>
        <aside class="sidebar">
            <div class="side">
                <div class="nav-contents">
                    <div class="logo">
                        <img src="../assets/video/download.gif" alt="">
                        <h2>Digital Shelf</h2>
                    </div>
                    <nav class="nav">
                        <ul>
                            <li><a href="admindashboard.php"><ion-icon name="apps-outline"></ion-icon> Dashboard</a></li>
                            <li><a href="students.php"><ion-icon name="people-outline"></ion-icon> Students</a></li>
                            <li><a href="courses.php"><ion-icon name="bookmarks-outline"></ion-icon> Courses</a></li>
                            <li><a href="enrollments.php"><ion-icon name="cube-outline"></ion-icon> Enrollments</a></li>
                            <li><a href="messages.php"><ion-icon name="chatbox-ellipses-outline"></ion-icon> Messages</a></li>
                            <li><a href="settings.php"><ion-icon name="settings-outline"></ion-icon> Settings</a></li>
                        </ul>

                    </nav>

                </div>

                <footer>
                    <div class="footer-wrapper">
                        <p>&copy; 2025 EBSU Digital Shelf Admin Dashboard ||
                            Developed by <a href="https://www.linkedin.com/feed/update/urn:li:ugcPost:7384151623176175619/" target="_blank">Confidence Mmesoma</a>
                        </p>
                    </div>
                </footer>
            </div>
        </aside>


        <!--------------------- MAIN CONTENT --------------------------->

        <main class="main-content">

            <!-- TOPBAR -->
            <header class="topbar">
                <div class="menu-toggle">
                    <ion-icon name="menu-outline"></ion-icon>
                </div>
                <div class="search-box">
                    <input type="search" placeholder="Search here...">
                </div>

                <div class="topbar-right">
                    <div class="profile">
                        <img src="<?= htmlspecialchars($lecturer['profile_image'] ?? 'default.jpg') ?>" alt="Admin Profile">
                        <span><?= htmlspecialchars($lecturer['username'] ?? 'Lecturer') ?></span>
                    </div>
                </div>
            </header>

            <!---------------- MAIN DASHBOARD CONTENT -------------------->

            <!-------------------- DASHBOARD SECTION --------------------->
            <section class="overview">
                <div class="card">
                    <div class="card-icon students">
                        <ion-icon name="people-outline"></ion-icon>
                    </div>
                    <div class="card-info">
                        <h3>Students</h3>
                        <h2 id="totalStudents">All Students</h2>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon instructors">
                        <ion-icon name="people-circle-outline"></ion-icon>
                    </div>
                    <div class="card-info">
                        <h3>Instructors</h3>
                        <h2 id="totalInstructors"><?= htmlspecialchars($totalInstructors) ?></h2>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon courses">
                        <ion-icon name="book-outline"></ion-icon>
                    </div>
                    <div class="card-info">
                        <h3>Courses</h3>
                        <h2 id="totalCourses">12</h2>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon enrollments">
                        <ion-icon name="person-add-outline"></ion-icon>
                    </div>
                    <div class="card-info">
                        <h3>Enrollments</h3>
                        <h2 id="totalEnrollments"><?= htmlspecialchars($totalStudents) ?></h2>
                    </div>
                </div>
            </section>

            <!------------------------ ENROLLMENTS-SECTION --------------------------->
            <section class="students-section">
                <div class="section-header">
                    <h2>Recent Students</h2>
                    <button class="view-btn" id="viewBtn">View All</button>
                </div>

                <div class="table-wrapper">
                    <table>
                        <thead>
                            <tr>
                                <th>S/N</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Faculty</th>
                                <th>Department</th>
                                <th>Level</th>
                                <th>Matric</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody id="studentsTableBody"></tbody>
                    </table>
                </div>
            </section>
        </main>

    </div>
    <?php include './includes/scriptLink.php'; ?>
</body>

</html>