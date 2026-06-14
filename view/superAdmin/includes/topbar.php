<?php
include '../../includes/SuperAdminControllers/superAdminChecksReg.php';

?>

<header class="topbar">
    <div class="menu-toggle">
        <ion-icon name="menu-outline"></ion-icon>
    </div>
    <div class="wlc">
        <h4>Welcome back, <?= htmlspecialchars($superAdmin['username']) ?></h4>
    </div>
    <div class="topbar-right">
        <div class="profile">
            <img src="<?= htmlspecialchars($superAdmin['profile_image'] ?? 'default.jpg') ?>" alt="Admin Profile">
            <span><?= htmlspecialchars($superAdmin['username'] ?? 'Admin') ?></span>
        </div>
    </div>
</header>