<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include '../../includes/adminAuth/settingsUpdate.php';

include '../../config/config.php';

$totalStudents = $dbconnection->query("SELECT COUNT(*) FROM students")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<?php include './includes/head.php'; ?>
<style>
    :root {
        --primary-color: #11c888;
        --delete-color: #f38b9509;
        --settingsCard-bg: #ffffff;
        --settingsCard-border: #e6e6e6;
        --text-color: #333;
        --muted-text: #6c757d;
    }

    .settings-section {
        padding: 40px;
    }

    .settingsHeader {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .settingsHeader .logout-btn {
        margin-top: 0;
    }

    .settings-section h2 {
        font-size: 1.8em;
        margin-bottom: 25px;
        font-weight: 600;
        color: #1a1a1a;
    }

    .settings-container {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 25px;
    }

    .settings-container .settingsCard {
        display: flex;
        flex-direction: column;
        align-items: left !important;
        justify-content: space-between;
        gap: 10px;
        background: var(--settingsCard-bg);
        border: 1px solid var(--settingsCard-border);
        border-radius: 16px;
        padding: 25px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }

    .settings-container .settingsCard:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
    }

    .settings-container .settingsCard h3 {
        margin-top: 0;
        font-size: 1.2em;
        font-weight: 600;
        margin-bottom: 15px;
        color: #111;
    }

    .settings-container .settingsCard label {
        font-size: 0.9em;
        color: var(--muted-text);
        display: block;
        margin-bottom: 6px;
    }

    .settings-container input[type="text"],
    .settings-container input[type="email"],
    .settings-container select {
        width: 100%;
        padding: 10px 12px;
        margin-bottom: 15px;
        border: 1px solid #ccc;
        border-radius: 8px;
        font-size: 0.95em;
        transition: all 0.3s;
    }

    .settings-container input:focus,
    .settings-container select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.1);
        outline: none;
    }

    .settings-container select {
        cursor: pointer;
    }

    .settings-container button {
        background-color: var(--primary-color);
        color: #fff;
        border: none;
        padding: 10px 18px;
        border-radius: 8px;
        cursor: pointer;
        font-size: 0.95em;
        font-weight: 500;
        transition: all 0.3s;
        width: 100%;
    }

    .settings-container button:hover {
        background-color: #3ce6aaff;
    }

    .settings-container .changeSecurity {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        height: 100%;
        position: relative;
    }

    .settings-container .changeSecurity .editImg {
        width: 200px;
        height: 200px;
        border-radius: 100%;
        overflow: hidden;
        border: 3px solid var(--primary-color);
    }

    .settings-container .changeSecurity .editImg img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .settings-container .changeSecurity .editImg .editImgBtn {
        position: absolute;
        bottom: 2%;
        right: 26%;
        font-size: 20px;
        cursor: pointer;
    }

    .settings-container .changeSecurity .editImg .editImgBtn i {
        background: #cecaca7e;
        border-radius: 50%;
        padding: 3px;
        color: var(--primary-color);
    }

    .editImgBtn {
        position: relative;
        display: inline-block;
    }

    .editImgBtn input[type="file"] {
        display: none;
    }

    .editImgBtn label {
        cursor: pointer;
        font-size: 26px;
        color: #555;
        transition: color 0.2s ease;

    }

    .settings-container .accent-color {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 12px;
        margin-top: 15px;
    }

    .settings-container input[type="color"] {
        width: 45px;
        height: 32px;
        border: none;
        cursor: pointer;
        border-radius: 100%;
        padding: 0;
    }

    .settings-container .delete {
        border: 1px solid #ffcccc;
        background-color: #fff5f5;
        text-align: center;
    }

    .settings-container .delete h3 {
        color: #a71d2a;
    }

    .settings-container .delete button {
        background-color: var(--delete-color);
        border: 1px solid #a71d2a;
        color: #a71d2a;
    }

    .logout-btn {
        margin-top: 40px;
        background-color: var(--delete-color);
        border: 1px solid #a71d2a;
        color: #a71d2a;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        transition: 0.3s;
    }

    @media(max-width: 600px) {
        .settings-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 25px;
        }

        .settings-section {
            padding: 10px;
        }
    }
</style>

<body>
    <div class="dashboard">
        <?php include './includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include './includes/topbar.php'; ?>

            <section class="settings-section">
                <div class="settingsHeader">
                    <h2>General Settings</h2>
                    <form action="../../includes/SuperAdminControllers/LogOutController.php" method="POST">
                        <a href="../../includes/SuperAdminControllers/LogOutController.php">
                            <button type="button" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </a>
                    </form>
                </div>

                <div class="settings-container">
                    <div class="settingsCard">
                        <h3>Update Profile</h3>
                        <form action="" method="POST" enctype="multipart/form-data">
                            <label>Full Name</label>
                            <input type="text" name="username" placeholder="Enter your name"
                                value="<?= htmlspecialchars($lecturer['username'] ?? 'Admin') ?>">

                            <label>Email Address</label>
                            <input type="email" name="email" placeholder="Enter your email"
                                value="<?= htmlspecialchars($lecturer['email'] ?? 'Email Address') ?>">

                            <button type="submit" name="save_changes">Save Changes</button>
                        </form>
                    </div>
                    <form action="" method="POST" enctype="multipart/form-data">
                        <div class="settingsCard">
                            <h3>Update Account</h3>
                            <input type="hidden" name="username" placeholder="Enter your name"
                                value="<?= htmlspecialchars($lecturer['username'] ?? 'Admin') ?>">
                            <input type="hidden" name="email" placeholder="Enter your email"
                                value="<?= htmlspecialchars($lecturer['email'] ?? 'Email Address') ?>">
                            <div class="changeSecurity">
                                <div class="editImg">
                                    <div class="editImgBtn">
                                        <input type="file" id="fileInput" name="profile_image">
                                        <label for="fileInput"><i class='bx bx-edit-alt'></i></label>
                                    </div>

                                    <img src="<?= htmlspecialchars($lecturer['profile_image'] ?? 'default.jpg') ?>" alt="">
                                </div>
                            </div>

                            <button type="submit" name="save_changes">Edit Profile</button>
                        </div>
                    </form>

                    <div class="settingsCard">
                        <h3>Appearance</h3>
                        <div class="toggle">
                            <span>Theme</span>
                            <select>
                                <option>Light</option>
                                <option>Dark</option>
                            </select>
                        </div>
                        <div class="accent-color">
                            <span>Accent Color</span>
                            <input type="color" value="#11c888">
                        </div>
                    </div>

                    <div class="settingsCard delete">
                        <h3>Danger Zone</h3>
                        <p>If you are tired of being part of the Super Admins, kindly click the button below.</p>
                        <button>Delete Account</button>
                    </div>
                </div>

                <form action="../../includes/SuperAdminControllers/LogOutController.php" method="POST">
                    <a href="../../includes/SuperAdminControllers/LogOutController.php">
                        <button type="button" class="logout-btn">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </a>
                </form>

            </section>
        </main>
    </div>
    <?php include './includes/scriptLink.php'; ?>
</body>


</html>