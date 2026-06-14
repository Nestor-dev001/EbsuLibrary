<?php
include '../../config/config.php';

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="enrollment-section">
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
            </section>
        </main>
    </div>
    <?php include './includes/scriptLink.php'; ?>
</body>

</html>