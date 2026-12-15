<footer class="footer">
    <div class="container footer-grid">
        <div>
            <h2><?php echo e($siteConfig['university_name']); ?></h2>
            <p><?php echo e($siteConfig['department_name']); ?> - <?php echo e($siteConfig['tagline']); ?></p>
        </div>
        <div>
            <h3>Department links</h3>
            <div class="footer-links">
                <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
                <a href="<?php echo $baseUrl; ?>/index.php#programmes">Academic programmes</a>
                <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
            </div>
        </div>
        <div>
            <h3>Student resources</h3>
            <div class="footer-links">
                <a href="<?php echo $baseUrl; ?>/auth/login.php">Student portal</a>
                <a href="<?php echo $baseUrl; ?>/auth/register.php">Student registration</a>
            </div>
        </div>
    </div>
    <div class="container footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> <?php echo e($siteConfig['university_name']); ?></span>
        <span><?php echo e($siteConfig['email']); ?> | <?php echo e($siteConfig['phone']); ?></span>
    </div>
</footer>
</body>
</html>
