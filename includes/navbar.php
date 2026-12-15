<nav class="navbar" aria-label="Primary navigation">
    <div class="navbar-inner">
        <a class="brand" href="<?php echo $baseUrl; ?>/index.php" aria-label="UniTrack Portal homepage">
            <span class="brand-mark">UT</span>
            <span>UniTrack Portal</span>
        </a>
        <div class="nav-links">
            <a href="<?php echo $baseUrl; ?>/index.php">Home</a>
            <?php if (!empty($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo $baseUrl; ?>/student/dashboard.php">Student Dashboard</a>
                <?php endif; ?>
                <span class="nav-user"><?php echo e($_SESSION['email']); ?></span>
                <a class="nav-button" href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo $baseUrl; ?>/auth/login.php">Login</a>
                <a class="nav-button" href="<?php echo $baseUrl; ?>/auth/register.php">Register</a>
            <?php endif; ?>
        </div>
    </div>
</nav>
