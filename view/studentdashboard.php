<?php
include '../includes/studentCheck.php'
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Student Dashboard — Digital Shelf</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
        integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link href="https://fonts.googleapis.com/css2?family=Audiowide&family=BBH+Sans+Bartle&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="studentdashboard.css">
</head>

<body>
    <div class="dashboard-wrapper">

        <!--===================== Sidebar ==========================-->
       <!-- aside -->
        <?php include './includes/sidebar.php'; ?>
        <!-- Main content area -->
        <main class="main" id="main" tabindex="-1">
            <!-- Topbar -->
            <?php include './includes/topnav.php'; ?>

            <section class="content">

                <!-- ===== Stats Cards Section ===== -->
                <div class="stats-section">
                    <div class="stat-card">
                        <div class="icon"><i class="fas fa-download"></i></div>
                        <div class="details">
                            <h3>Downloads</h3>
                            <p>12</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="icon"><i class="fas fa-clock"></i></div>
                        <div class="details">
                            <h3>Recently Viewed</h3>
                            <p>5</p>
                        </div>
                    </div>

                    <div class="stat-card">
                        <div class="icon"><i class="fas fa-bell"></i></div>
                        <div class="details">
                            <h3>Notifications</h3>
                            <p>3</p>
                        </div>
                    </div>
                </div>

            </section>

            <!-- ===== Recent Materials Section ===== -->
            <section class="recent-materials">
                <div class="section-header">
                    <h3>Recent Materials</h3>
                    <form action="studentdashboard.php" method="GET" class="search-bar">
                        <input type="text" name="search" id="searchInput" placeholder="Search materials..." required>
                        <button type="submit"><i class="fas fa-search"></i> </button>
                    </form>
                </div>

                <div class="announceResult">
                    <?php if (!empty($searchTerm)): ?>
                        <h3>Search Results for '<em><?= htmlspecialchars($searchTerm) ?></em>' <i class='bx bx-check-circle'></i></h3>
                    <?php else: ?>
                        <style>
                            .announceResult {
                                display: none;
                            }
                        </style>
                    <?php endif; ?>
                </div>

                <div class="materials-grid">
                    <?php if (!empty($books)): ?>
                        <?php foreach ($books as $book): ?>
                            <div class="material-card">
                                <?php if (!empty($book['thumbnail'])): ?>
                                    <img src="<?= htmlspecialchars($book['thumbnail']) ?>" alt="Book cover">
                                <?php endif; ?>

                                <div class="book-info">
                                    <h4>
                                        <?= strlen($book['title']) <= 30 ? htmlspecialchars($book['title']) : htmlspecialchars(substr($book['title'], 0, 30)) . "..." ?>
                                    </h4>
                                    <p>By:
                                        <?= strlen($book['authors']) <= 35 ? htmlspecialchars($book['authors']) : htmlspecialchars(substr($book['authors'], 0, 35)) . "...." ?>
                                    </p>
                                    <a href="bookDetail.php?id=<?= $book['id'] ?>" class="view-btn">View Book</a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php elseif (!empty($searchTerm)): ?>
                        <p>No results found.</p>
                    <?php endif; ?>
                </div>
            </section>

            <!-- ===== Student Profile Section ===== -->
            <section class="student-profile">
                <h3>My Profile</h3>

                <div class="profile-card">
                    <div class="profile-info">
                        <img src="<?= htmlspecialchars($student['profile_image']) ?>" alt="Profile Picture">
                        <div class="profileDetails">
                            <h4><?= htmlspecialchars($student['username']) ?></h4>
                            <p>Department: <?= htmlspecialchars($student['department']) ?></p>
                            <p>Level: <?= htmlspecialchars($student['level']) ?></p>
                        </div>
                    </div>
                    <button id="editProfileBtn" class="edit-btn">Edit Profile</button>
                </div>
            </section>

            <!-- ===== Profile Edit Modal ===== -->
            <div id="editProfileModal" class="modal">
                <div class="modal-content">
                    <span class="close-btn">&times;</span>
                    <h3>Edit Profile</h3>
                    <form id="editProfileForm">
                        <label for="name">Full Name</label>
                        <input type="text" id="name" value="<?= htmlspecialchars($student['username']) ?>" required>

                        <label for="department">Department</label>
                        <input type="text" id="department" value="<?= htmlspecialchars($student['stuClass']) ?>" required>

                        <label for="level">Level</label>
                        <input type="text" id="level" value="<?= htmlspecialchars($student['stuClass']) ?>" required>

                        <button type="submit" class="save-btn">Save Changes</button>
                    </form>
                </div>
            </div>


        </main>
    </div>

    <script src="studentdashboard.js"></script>
</body>

</html>