<header class="public-header">
    <nav class="public-nav container" aria-label="Primary navigation">
        <a class="brand" href="<?php echo $baseUrl; ?>/index.php" aria-label="<?php echo e($siteConfig['portal_name']); ?> homepage">
            <span class="brand-mark" aria-hidden="true">UT</span>
            <span class="brand-copy">
                <strong><?php echo e($siteConfig['portal_name']); ?></strong>
                <span><?php echo e($siteConfig['department_name']); ?></span>
            </span>
        </a>
        <div class="nav-links" aria-label="Department navigation">
            <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
            <a href="<?php echo $baseUrl; ?>/index.php#programmes">Programmes</a>
            <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
        </div>
        <div class="nav-actions">
            <?php if (!empty($_SESSION['user_id'])): ?>
                <?php if ($_SESSION['role'] === 'admin'): ?>
                    <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?php echo $baseUrl; ?>/student/dashboard.php">Student Dashboard</a>
                <?php endif; ?>
                <span class="nav-user"><?php echo e($_SESSION['email']); ?></span>
                <a class="button button-secondary" href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
            <?php else: ?>
                <a class="button button-secondary" href="<?php echo $baseUrl; ?>/auth/login.php">Student Portal</a>
                <a class="button button-primary" href="<?php echo $baseUrl; ?>/auth/register.php">Register</a>
            <?php endif; ?>
        </div>
        <details class="mobile-nav">
            <summary>Menu</summary>
            <div class="mobile-nav-links">
                <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
                <a href="<?php echo $baseUrl; ?>/index.php#programmes">Programmes</a>
                <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">Admin Dashboard</a>
                    <?php else: ?>
                        <a href="<?php echo $baseUrl; ?>/student/dashboard.php">Student Dashboard</a>
                    <?php endif; ?>
                    <a href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
                <?php else: ?>
                    <a href="<?php echo $baseUrl; ?>/auth/login.php">Student Portal</a>
                    <a href="<?php echo $baseUrl; ?>/auth/register.php">Register</a>
                <?php endif; ?>
            </div>
        </details>
    </nav>
</header>
