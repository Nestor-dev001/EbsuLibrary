<?php
include '../../config/config.php';

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>
<style>
    @media(max-width: 600px) {
        .admin-section .section-header {
            display: flex;
            flex-direction: column;
            width: 100%;
            margin-bottom: 10px;
        }

        table {
            border-radius: 20px;
            border: 1px solid #00000015;
            min-width: 700px;
        }

        table thead tr th,
        tbody tr td {
            font-size: 12px;
        }

        .admin-section .section-header h2 {
            width: 100%;
            order: 1;
        }

        .admin-section .section-header a,
        button {
            width: 100%;
            margin: 3px 0;
            order: 2;
        }

        thead {
            background: transparent;
            border-top: 1px solid #00000015;
            border-bottom: 1px solid #00000015;
            color: #555353ff;
        }

        .status {
            padding: 5px 10px;
            border-radius: 5px;
            font-weight: 500;
            display: inline-block;
            min-width: 60px;
            text-align: center;
            color: #fff;
            font-size: 0.55rem;
        }

        tbody tr:nth-child(even) {
            background-color: #ffffffff;
        }

        tbody tr:hover {
            background-color: #f2f5f4ff;
        }
    }
</style>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="admin-section">
                <section class="admins-section">
                    <div class="section-header">
                        <a href="../../authentication/lecturerregistration.php"><button class="view-btn">+Add sub admins</button></a>
                        <h2>Recent Admins</h2>
                        <button class="view-btn" id="viewAdminBtn">View All</button>
                    </div>

                    <div class="table-wrapper">
                        <table>
                            <thead>
                                <tr>
                                    <th>S/N</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Course</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody id="adminsTableBody">

                            </tbody>
                        </table>
                    </div>
                </section>
            </section>


        </main>
    </div>
    <?php include './includes/scriptLink.php'; ?>
</body>

</html>