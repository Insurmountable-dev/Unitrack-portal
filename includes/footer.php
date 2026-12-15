<?php
$footerScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
if (strpos($footerScript, '/auth/') !== false) {
?>
<footer class="auth-footer">
    <span>&copy; <?php echo date('Y'); ?> <?php echo e($siteConfig['university_name']); ?></span>
    <span><?php echo e($siteConfig['office_hours']); ?></span>
</footer>
<?php
} elseif (strpos($footerScript, '/admin/') !== false
    || strpos($footerScript, '/student/') !== false
    || strpos($footerScript, '/records/') !== false
    || strpos($footerScript, '/enquiries/') !== false
    || strpos($footerScript, '/programmes/') !== false
) {
?>
<footer class="app-footer">
    <span>&copy; <?php echo date('Y'); ?> <?php echo e($siteConfig['portal_name']); ?></span>
</footer>
<?php
} else {
?>
<footer class="pub-footer">
    <div class="pub-container pub-footer-grid">
        <div>
            <h2><?php echo e($siteConfig['university_name']); ?></h2>
            <p><?php echo e($siteConfig['department_name']); ?></p>
            <p><?php echo e($siteConfig['tagline']); ?></p>
        </div>
        <div>
            <h3>Department</h3>
            <div class="pub-footer-links">
                <a href="<?php echo $baseUrl; ?>/index.php#about">About</a>
                <a href="<?php echo $baseUrl; ?>/index.php#programmes">Academic programmes</a>
                <a href="<?php echo $baseUrl; ?>/index.php#contact">Contact</a>
            </div>
        </div>
        <div>
            <h3>Student resources</h3>
            <div class="pub-footer-links">
                <a href="<?php echo $baseUrl; ?>/auth/login.php">Student portal</a>
                <a href="<?php echo $baseUrl; ?>/auth/register.php">Student registration</a>
            </div>
        </div>
        <div>
            <h3>Contact</h3>
            <div class="pub-footer-contact">
                <span><?php echo icon('mail', 'icon-sm'); ?> <?php echo e($siteConfig['email']); ?></span>
                <span><?php echo icon('phone', 'icon-sm'); ?> <?php echo e($siteConfig['phone']); ?></span>
                <span><?php echo icon('map-pin', 'icon-sm'); ?> <?php echo e($siteConfig['address']); ?></span>
                <span><?php echo icon('clock', 'icon-sm'); ?> <?php echo e($siteConfig['office_hours']); ?></span>
            </div>
        </div>
    </div>
    <div class="pub-container pub-footer-bottom">
        <span>&copy; <?php echo date('Y'); ?> <?php echo e($siteConfig['university_name']); ?></span>
        <span><?php echo e($siteConfig['department_name']); ?></span>
    </div>
</footer>
<?php } ?>
</body>
</html>
