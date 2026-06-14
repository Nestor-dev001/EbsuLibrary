<header class="topbar">
    <div class="topbar-left">
        <button id="sidebar-toggle"><i class="fas fa-bars"></i></button>
        <div class="welcome">
            <h4>Welcome back, <?= htmlspecialchars($student['username']) ?></h4>
            <p class="muted">Here's your activity overview</p>
        </div>
    </div>

    <div class="topbar-right">
        <div class="user">
            <img src="<?= htmlspecialchars($student['profile_image']) ?>" alt="Profile photo" class="avatar">
            <span class="username"><?= htmlspecialchars($student['username']) ?></span>
        </div>
    </div>
</header>