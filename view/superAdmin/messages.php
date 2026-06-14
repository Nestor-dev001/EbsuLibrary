<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

include '../../config/config.php';
include '../../includes/SuperAdminControllers/superAdminChecksReg.php';

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();

$message = '';

/* ============================
        DELETE message
============================ */
if (isset($_POST['delete_id'])) {
    $delete_id = intval($_POST['delete_id']);
    $stmt = $dbconnection->prepare("DELETE FROM messages WHERE id = :id");
    $stmt->bindParam(':id', $delete_id, PDO::PARAM_INT);
    $stmt->execute();
    $message = "Message deleted successfully!";
}

/* ============================
        UPDATE message
============================ */
if (isset($_POST['update_id'])) {
    $update_id = intval($_POST['update_id']);
    $newHeader = trim($_POST['editHeader']);
    $newContent = trim($_POST['editContent']);

    if (!empty($newHeader) && !empty($newContent)) {
        $stmt = $dbconnection->prepare("
            UPDATE messages 
            SET messageHeader = :header, messageContent = :content 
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

/* ============================
         ADD message
============================ */
if (isset($_POST['submit'])) {
    $messageHeader = trim($_POST['messageHeader']);
    $messageContent = trim($_POST['messageContent']);

    if (!empty($messageHeader) && !empty($messageContent)) {
        try {
            $stmt = $dbconnection->prepare("
                INSERT INTO messages (messageHeader, messageContent)
                VALUES (:messageHeader, :messageContent)
            ");
            $stmt->bindParam(':messageHeader', $messageHeader);
            $stmt->bindParam(':messageContent', $messageContent);

            if ($stmt->execute()) {
                $message = "Message sent successfully!";
            } else {
                $message = "Failed to send message.";
            }
        } catch (PDOException $e) {
            $message = "Database error: " . $e->getMessage();
        }
    } else {
        $message = "Please fill in all fields.";
    }
}

$messages = $dbconnection->query("SELECT * FROM messages ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>

<style>
    :root {
        --primary-color: #11c888;
        --delete-color: #dc3545;
        --card-bg: #ffffff;
        --card-border: #e6e6e6;
        --text-color: #525050ff;
        --muted-text: #6c757d;
    }

    .message-section {
        display: flex;
        gap: 20px;
        flex-wrap: wrap;
    }

    .message-container {
        background-color: var(--card-bg);
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        width: 400px;
        padding: 30px;
        max-height: fit-content;
    }

    .message-container h2 {
        text-align: center;
        color: #0f0236ff;
        margin-bottom: 25px;
    }

    label {
        font-weight: 600;
        color: #555;
        display: block;
        margin-bottom: 6px;
    }

    .message-container input,
    textarea {
        width: 100%;
        padding: 12px;
        margin-bottom: 18px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }

    .message-container input:focus,
    textarea:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 6px rgba(76, 255, 157, 0.3);
    }

    .message-container textarea {
        resize: none;
        height: 120px;
    }

    button {
        background-color: var(--primary-color);
        color: white;
        font-size: 14px;
        border: none;
        border-radius: 8px;
        padding: 12px;
        cursor: pointer;
        width: 100%;
        transition: 0.3s;
    }

    button:hover {
        background-color: #29d397;
    }

    .success-message {
        text-align: center;
        color: green;
        font-weight: 600;
        margin-bottom: 10px;
    }

    .messageDisplay {
        flex: 1;
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        padding: 20px;
        max-height: 500px;
        overflow-y: auto;
    }

    .messageDisplay::-webkit-scrollbar {
        width: 5px;
    }

    .messageDisplay::-webkit-scrollbar-thumb {
        background: #aeafafff;
        border-radius: 20px;
    }

    .messageCard {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
        border-left: 3px solid var(--primary-color);
        padding: 15px;
        margin-bottom: 15px;
    }

    .messageCard h3 {
        margin-bottom: 4px;
        color: #090127ff;
        font-size: 15px;
    }

    .messageCard p {
        font-size: 12px;
        color: var(--text-color);
    }

    .actions {
        margin-top: 8px;
        display: flex;
        justify-content: right;
        gap: 10px;
    }

    .actions button {
        padding: 5px 8px;
        border-radius: 6px;
        cursor: pointer;
        width: 60px;
        font-size: 11px;
    }

    .actions .delete-btn {
        background-color: transparent;
        color: var(--delete-color);
        border: 1px solid var(--delete-color);
    }

    .actions .edit-btn {
        background-color: transparent;
        color: var(--primary-color);
        border: 1px solid var(--primary-color);
    }

    .edit-form {
        margin-top: 10px;
        border-top: 1px dashed #ccc;
        padding-top: 10px;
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

    .edit-form .update_btn {
        display: flex;
        align-items: center;
        width: 40px;
        height: 40px;
        border-radius: 50%;
        margin-top: -15px;
        font-size: 20px;

    }

    @media(max-width: 1200px) {
        .message-section {
            flex-direction: column;
            justify-content: center;
            width: 100%;
            overflow-y: auto;
        }

        .message-section .messageDisplay {
            overflow: auto;
            padding: 10px;
        }

        .message-section .message-container {
            width: 100%;
        }
    }

    @media(max-width: 600px) {
        .message-section .message-container {
            width: 100%;
        }
    }
</style>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="message-section">
                <div class="message-container">
                    <h2>Send Message</h2>

                    <?php if (!empty($message)): ?>
                        <p class="success-message"><?= htmlspecialchars($message) ?></p>
                    <?php endif; ?>

                    <form method="POST">
                        <label for="subject">Subject</label>
                        <input type="text" name="messageHeader" id="subject" placeholder="Enter message subject" required>

                        <label for="message">Message</label>
                        <textarea id="message" name="messageContent" placeholder="Write your message here..." required></textarea>

                        <button type="submit" name="submit">Send Message</button>
                    </form>
                </div>

                <div class="messageDisplay">
                    <?php if (empty($messages)): ?>
                        <p>No messages yet.</p>
                    <?php else: ?>
                        <?php foreach ($messages as $message): ?>
                            <div class="messageCard">
                                <h3><?= htmlspecialchars($message['messageHeader']) ?></h3>
                                <p><?= nl2br(htmlspecialchars($message['messageContent'])) ?></p>

                                <div class="actions">
                                    <button type="button" class="edit-btn" onclick="toggleEditForm(<?= $message['id'] ?>)">
                                        Edit
                                    </button>

                                    <form method="POST">
                                        <input type="hidden" name="delete_id" value="<?= $message['id'] ?>">
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                </div>

                                <div class="edit-form" id="edit-form-<?= $message['id'] ?>" style="display: none;">
                                    <form method="POST">
                                        <input type="hidden" name="update_id" value="<?= $message['id'] ?>">
                                        <label class="edit-header">
                                            Subject
                                            <span onclick="toggleEditForm(<?= $message['id'] ?>)">
                                                <i class='bx bx-x'></i>
                                            </span>
                                        </label>
                                        <input type="text" name="editHeader" value="<?= htmlspecialchars($message['messageHeader']) ?>" required>
                                        <label>Message</label>
                                        <textarea name="editContent" required><?= htmlspecialchars($message['messageContent']) ?></textarea>
                                        <div class="updateAction">
                                            <button class="update_btn" type="submit"><i class='bx bx-send-alt'></i></button>
                                        </div>
                                    </form>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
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
    </script>

    <?php include './includes/scriptLink.php'; ?>
</body>

</html>