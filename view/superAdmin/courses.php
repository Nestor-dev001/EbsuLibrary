<?php
include '../../includes/SuperAdminControllers/superAdminChecksReg.php';
include '../../config/config.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['course_name'])) {
    $courseName = trim($_POST['course_name']);
    $description = trim($_POST['description']);
    $imageName = '';

    if (!empty($_FILES['course_image']['name'])) {
        $targetDir = "../../uploads/courses/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $imageName = time() . "_" . basename($_FILES['course_image']['name']);
        $targetFile = $targetDir . $imageName;

        if (move_uploaded_file($_FILES['course_image']['tmp_name'], $targetFile)) {
            $message = "Course image uploaded successfully!";
        } else {
            $message = "Failed to upload image.";
        }
    }

    $stmt = $dbconnection->prepare("
        INSERT INTO courses (course_name, description, image)
        VALUES (:name, :desc, :image)
    ");
    if ($stmt->execute([
        ':name' => $courseName,
        ':desc' => $description,
        ':image' => $imageName
    ])) {
        $message = "Course uploaded successfully!";
    } else {
        $message = "Failed to upload course!";
    }
}

if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $dbconnection->prepare("DELETE FROM courses WHERE id = :id");
    $stmt->bindParam(':id', $delete_id, PDO::PARAM_INT);
    $stmt->execute();

    $message = "Course deleted successfully!";
}



if (isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $newHeader = $_POST['editTitle'];
    $newContent = $_POST['editContent'];

    if (!empty($newHeader) && !empty($newContent)) {
        $stmt = $dbconnection->prepare("
            UPDATE courses 
            SET course_name = :header, description = :content 
            WHERE id = :id
        ");
        $stmt->bindParam(':header', $newHeader);
        $stmt->bindParam(':content', $newContent);
        $stmt->bindParam(':id', $update_id, PDO::PARAM_INT);
        $stmt->execute();
        $message = "Message updated successfully!";
    } else {
        $message = "Fields cannot be empty.";
    }
}


$courses = $dbconnection->query("SELECT * FROM courses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>


<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>

<head>
    <style>
        .course-section h2 {
            text-align: center;
            color: #696868ff;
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
            background-color: #15df98ff;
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
            height: fit-content;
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

        .edit-form {
            margin-top: 10px;
            border-top: 1px dashed #ccc;
            padding: 10px;
        }

        .edit-form input,
        textarea {
            width: 100%;
            padding: 12px;
            margin-bottom: 18px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 12px;
            outline: none;
            transition: 0.3s;
            color: var(--text-color);
        }

        .edit-form input:focus,
        textarea:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 6px rgba(76, 255, 157, 0.3);
        }

        .edit-form textarea {
            resize: none;
            height: 120px;
        }

        .edit-form textarea::-webkit-scrollbar {
            width: 2px;
        }

        .edit-form textarea::-webkit-scrollbar-thumb {
            background: #aeafafff;
            border-radius: 20px;
        }

        .edit-form .edit-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .edit-form .edit-header span {
            padding: 2px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            background: #60666b54;
            color: #fff;
            cursor: pointer;
        }

        .edit-form .updateAction {
            display: flex;
            align-items: center;
            justify-content: right;
        }

        .edit-form .updateAction .update_bn {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-top: -15px;
            font-size: 20px;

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
            padding: 10px 10px;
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
</head>

<body>

    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="course-section">
                <div class="container">
                    <h2>Upload New Course</h2>

                    <?php if ($message): ?>
                        <div class="alert"><?= htmlspecialchars($message) ?></div>
                    <?php endif; ?>

                    <form method="POST" enctype="multipart/form-data">
                        <label for="">Course Name</label>
                        <input class="courseNameInput" type="text" name="course_name" required>

                        <label for="">Course Description</label>
                        <textarea name="description" rows="4" required></textarea>

                        <label for="">Course Image (Mustn't have a cover)</label>
                        <input type="file" name="course_image">

                        <button type="submit">Upload Course</button>
                    </form>

                    <h2>All Courses</h2>
                    <div class="course-grid">
                        <?php foreach ($courses as $course): ?>
                            <div class="course-card">
                                <div class="courseImg">
                                    <?php if ($course['image'] && file_exists("../../uploads/courses/" . $course['image'])): ?>
                                        <img src="<?= "../../uploads/courses/" . htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>">
                                    <?php endif; ?>
                                </div>
                                <div class="content">
                                    <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                                    <p><?= strlen(htmlspecialchars($course['description'])) <= 35 ? htmlspecialchars($course['description']) : htmlspecialchars(substr($course['description'], 0, 35)) . "..."; ?></p>
                                </div>
                                <div class="actions">
                                    <button type="button" class="edit-btn" onclick="toggleView(<?= $course['id'] ?>)">
                                        View
                                    </button>
                                    <button type="button" class="edit-btn" onclick="toggleEditForm(<?= $course['id'] ?>)">
                                        Edit
                                    </button>
                                    <form method="POST">
                                        <input type="hidden" name="delete_id" value="<?= $course['id'] ?>">
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                </div>
                                <div class="edit-form" id="edit-form-<?= $course['id'] ?>" style="display: none;">
                                    <form method="POST">
                                        <input type="hidden" name="update_id" value="<?= $course['id'] ?>">
                                        <label class="edit-header">
                                            Subject
                                            <span onclick="toggleEditForm(<?= $course['id'] ?>)">
                                                <i class='bx bx-x'></i>
                                            </span>
                                        </label>
                                        <input type="text" name="editTitle" value="<?= htmlspecialchars($course['course_name']) ?>" required>
                                        <label>Message</label>
                                        <textarea name="editContent" required><?= htmlspecialchars($course['description']) ?></textarea>
                                        <div class="updateAction">
                                            <button class="update_bn" type="submit"><i class='bx bx-send-alt'></i></button>
                                        </div>
                                    </form>
                                </div>

                                <div class="view-book" id="view-book-<?= $course['id'] ?>" style="display: none;">
                                    <p class="cancel" onclick="toggleView(<?= $course['id'] ?>)">
                                        <i class='bx bx-x'></i>
                                    </p>
                                    <div class="courseImg">
                                        <?php if ($course['image'] && file_exists("../../uploads/courses/" . $course['image'])): ?>
                                            <img src="<?= "../../uploads/courses/" . htmlspecialchars($course['image']) ?>" alt="<?= htmlspecialchars($course['course_name']) ?>">
                                        <?php endif; ?>
                                    </div>
                                    <div class="content">
                                        <h3><?= htmlspecialchars($course['course_name']) ?></h3>
                                        <p><?= htmlspecialchars($course['description']); ?></p>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <script>
        function toggleEditForm(id) {
            const form = document.getElementById('edit-form-' + id);
            if (form.style.display === 'none') {
                form.style.display = 'block';
            } else {
                form.style.display = 'none';
            }
        }

        function toggleView(id) {
            const course = document.getElementById('view-book-' + id);
            if (course.style.display === 'none') {
                course.style.display = 'block';
            } else {
                course.style.display = 'none';
            }
        }
    </script>
    <?php include './includes/scriptLink.php'; ?>

</body>

</html>