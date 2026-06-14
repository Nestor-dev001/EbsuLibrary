<?php
include '../includes/studentCheck.php';
include './includes/head_structure.php';
include '../config/config.php';

$courses = $dbconnection->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<style>
    .course-section h2 {
        text-align: center;
        color: #696868ff;
        margin-bottom: 20px;
    }

    .course-section .alert {
        background-color: #e0f7fa;
        border: 1px solid #8de492ff;
        padding: 10px;
        margin-bottom: 20px;
        text-align: center;
        color: #00796b;
        border-radius: 5px;
    }

    .course-sectionform {
        background-color: #fff;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        margin-bottom: 40px;
    }

    .course-section label {
        display: block;
        margin-bottom: 5px;
        font-weight: bold;
        color: #505050ff;
    }

    .course-section input[type="text"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 5px;
        border: 1px solid #ccc;
        resize: none;
        outline: none;
        transition: ease all 0.3s;
    }

    .course-section input[type="text"]:focus-within,
    textarea:focus-within {
        border-color: #11c888;
        box-shadow: 0 0 6px rgba(76, 255, 157, 0.3);
    }

    input[type="file"] {
        cursor: pointer;
    }

    .course-section button {
        background-color: #11c888;
        color: white;
        border: none;
        padding: 12px 20px;
        border-radius: 5px;
        cursor: pointer;
    }

    .course-section button:hover {
        background-color: #2fe0a2ff;
    }

    .course-section .course-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .course-section .course-card {
        background-color: #fff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        display: flex;
        flex-direction: column;
    }

    .course-section .course-card .courseImg {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 150px;
        width: 100%;
        padding: 10px 0 0 0;
    }

    .course-section .course-card .courseImg img {
        width: auto;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .course-section .course-card .content {
        padding: 15px;
        flex: 1;
    }

    .course-section .course-card h3 {
        margin: 0 0 10px;
        font-size: 18px;
        color: #333;
    }

    .course-section .course-card p {
        font-size: 14px;
        color: #555;
        flex: 1;
    }

    .course-section .course-card .actions {
        padding: 10px 15px;
        display: flex;
        justify-content: center;
        gap: 10px;
    }

    .course-section .course-card .actions button {
        background-color: #11c888;
        padding: 8px 12px;
        font-size: 14px;
        width: 100%;
    }

    .course-section .course-card .actions button.delete-btn {
        background-color: #f44336;
    }

    .course-section .course-card .actions button:hover {
        opacity: 0.9;
    }

    .course-section .view-book .courseImg {
        display: flex;
        align-items: center;
        justify-content: center;
        height: 150px;
        width: 100%;
        padding: 10px 0 0 0;
    }

    .course-section .view-book .courseImg img {
        width: auto;
        height: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .course-section {
        position: relative;
    }

    .course-section .view-book {
        background: #fff;
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        right: 0;
        padding: 10px 10px 50px 10px;
        min-height: 100vh;
        height: fit-content;
    }

    .course-section .view-book .cancel {
        text-align: right;
        width: 100%;
    }

    .course-section .view-book .cancel i {
        padding: 4px;
        border-radius: 50%;
        background: #60666b54;
        cursor: pointer;
    }

    .course-section .view-book .courseImg {
        margin: 70px 0 0 0;
    }

    @media(max-width: 600px) {
        .course-section button {
            width: 100%;
            margin: 0 0 30px 0;
        }
    }
</style>

<body>
    <div class="dashboard-wrapper">
        <?php include './includes/sidebar.php' ?>
        <main class="main" id="main" tabindex="-1">
            <?php include './includes/topnav.php'; ?>
            <div class="course-section">
                <h2>All Courses</h2>
                <div class="course-grid">
                    <?php foreach ($courses as $course): ?>
                        <div class="course-card">
                            <div class="courseImg">
                                <?php if ($course['image'] && file_exists("../uploads/courses/" . $course['image'])): ?>
                                    <img src="<?= "../uploads/courses/" . htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="content">
                                <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                                <p><?= strlen(htmlspecialchars($course['description'])) <= 35 ? htmlspecialchars($course['description']) : htmlspecialchars(substr($course['description'], 0, 35)) . "..."; ?></p>
                            </div>
                            <button type="button" class="edit-btn" onclick="toggleView(<?= $course['id'] ?>)">
                                View
                            </button>
                        </div>
                        <div class="view-book" id="view-book-<?= $course['id'] ?>" style="display: none;">
                            <p class="cancel" onclick="toggleView(<?= $course['id'] ?>)">
                                <i class='bx bx-x'></i>
                            </p>
                            <div class="courseImg">
                                <?php if ($course['image'] && file_exists("../uploads/courses/" . $course['image'])): ?>
                                    <img src="<?= "../uploads/courses/" . htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>">
                                <?php endif; ?>
                            </div>
                            <div class="content">
                                <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                                <p><?= htmlspecialchars($course['description']); ?></p>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </main>
    </div>
    <script>
        function toggleView(id) {
            const course = document.getElementById('view-book-' + id);
            if (course.style.display === 'none') {
                course.style.display = 'block';
            } else {
                course.style.display = 'none';
            }
        }
    </script>
</body>