<aside class="sidebar" aria-label="Dashboard navigation">
    <h2>Navigation</h2>
    <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
        <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">Dashboard</a>
        <a href="<?php echo $baseUrl; ?>/admin/students.php">Students</a>
        <a href="<?php echo $baseUrl; ?>/programmes/index.php">Programmes</a>
        <a href="<?php echo $baseUrl; ?>/enquiries/index.php">Enquiries</a>
    <?php else: ?>
        <a href="<?php echo $baseUrl; ?>/student/dashboard.php">Dashboard</a>
        <a href="<?php echo $baseUrl; ?>/student/profile.php">My Profile</a>
        <a href="<?php echo $baseUrl; ?>/programmes/view.php">My Programme</a>
        <a href="<?php echo $baseUrl; ?>/enquiries/index.php">Enquiries</a>
    <?php endif; ?>
</aside>
