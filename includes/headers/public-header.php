<?php icon_sprite(); ?>
<header class="pub-header">
    <div class="pub-utility">
        <div class="pub-container pub-utility-inner">
            <span><?php echo icon('phone', 'icon-sm'); ?> <?php echo e($siteConfig['phone']); ?></span>
            <span><?php echo icon('mail', 'icon-sm'); ?> <?php echo e($siteConfig['email']); ?></span>
            <span><?php echo icon('clock', 'icon-sm'); ?> <?php echo e($siteConfig['office_hours']); ?></span>
        </div>
    </div>
    <nav class="pub-nav" aria-label="Public website navigation">
        <div class="pub-container pub-nav-inner">
            <a class="pub-brand" href="<?php echo $baseUrl; ?>/index.php" aria-label="<?php echo e($siteConfig['portal_name']); ?> homepage">
                <span class="pub-brand-mark" aria-hidden="true">UT</span>
                <span class="pub-brand-copy">
                    <strong><?php echo e($siteConfig['university_name']); ?></strong>
                    <span><?php echo e($siteConfig['department_name']); ?></span>
                </span>
            </a>
            <div class="pub-links">
                <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
                <a href="<?php echo $baseUrl; ?>/index.php#programmes">Programmes</a>
                <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
            </div>
            <div class="pub-actions">
                <?php if (!empty($_SESSION['user_id'])): ?>
                    <?php if ($_SESSION['role'] === 'admin'): ?>
                        <a class="pub-button pub-button-secondary" href="<?php echo $baseUrl; ?>/admin/dashboard.php">Dashboard</a>
                    <?php else: ?>
                        <a class="pub-button pub-button-secondary" href="<?php echo $baseUrl; ?>/student/dashboard.php">Student Portal</a>
                    <?php endif; ?>
                <?php else: ?>
                    <a class="pub-button pub-button-secondary" href="<?php echo $baseUrl; ?>/auth/login.php">Login</a>
                    <a class="pub-button pub-button-primary" href="<?php echo $baseUrl; ?>/auth/register.php"><?php echo icon('plus', 'icon-sm'); ?> Register</a>
                <?php endif; ?>
            </div>
            <details class="pub-mobile-nav">
                <summary aria-label="Open public navigation"><?php echo icon('menu', 'icon-md'); ?></summary>
                <div class="pub-mobile-links">
                    <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
                    <a href="<?php echo $baseUrl; ?>/index.php#programmes">Programmes</a>
                    <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
                    <a href="<?php echo $baseUrl; ?>/auth/login.php">Login</a>
                    <a href="<?php echo $baseUrl; ?>/auth/register.php">Register</a>
                </div>
            </details>
        </div>
    </nav>
</header>
