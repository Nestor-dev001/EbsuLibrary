<?php
include '../../includes/SuperAdminControllers/superAdminChecksReg.php';

?>

<!DOCTYPE html>
<html lang="en">
    <?php include './includes/head.php'; ?>

<body>
    <div class="dashboard">
        <!------------------------ SIDEBAR ------------------------------------>
        <?php include './includes/sidebar.php'; ?>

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
                        <img src="<?= htmlspecialchars($superAdmin['profile_image'] ?? 'default.jpg') ?>" alt="Admin Profile">
                        <span><?= htmlspecialchars($superAdmin['username'] ?? 'Admin') ?></span>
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