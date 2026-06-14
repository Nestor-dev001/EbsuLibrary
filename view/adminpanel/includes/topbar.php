<?php
include '../../includes/adminsCheck.php';

?>

<header class="topbar">
    <div class="menu-toggle">
        <ion-icon name="menu-outline"></ion-icon>
    </div>
    <div class="wlc">
        <h4>Welcome back, <?= htmlspecialchars($lecturer['username']) ?></h4>
    </div>
    <div class="topbar-right">
        <div class="profile">
            <img src="<?= htmlspecialchars($lecturer['profile_image'] ?? 'default.jpg') ?>" alt="Admin Profile">
            <span><?= htmlspecialchars($lecturer['username'] ?? 'Lecturer') ?></span>
        </div>
    </div>
</header>
