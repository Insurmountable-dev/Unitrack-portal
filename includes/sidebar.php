<aside class="app-sidebar" aria-label="Dashboard navigation">
    <h2>Navigation</h2>
    <nav>
        <?php if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="<?php echo $baseUrl; ?>/admin/dashboard.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'dashboard.php' && strpos($_SERVER['SCRIPT_NAME'], '/admin/') !== false ? 'active' : ''; ?>">Overview</a>
            <a href="<?php echo $baseUrl; ?>/admin/students.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/admin/students.php') !== false || strpos($_SERVER['SCRIPT_NAME'], '/records/') !== false ? 'active' : ''; ?>">Student Management</a>
            <a href="<?php echo $baseUrl; ?>/programmes/index.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/programmes/') !== false ? 'active' : ''; ?>">Academic Programmes</a>
            <a href="<?php echo $baseUrl; ?>/enquiries/index.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/enquiries/') !== false ? 'active' : ''; ?>">Student Enquiries</a>
            <a href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
        <?php else: ?>
            <a href="<?php echo $baseUrl; ?>/student/dashboard.php" class="<?php echo basename($_SERVER['SCRIPT_NAME']) === 'dashboard.php' && strpos($_SERVER['SCRIPT_NAME'], '/student/') !== false ? 'active' : ''; ?>">Dashboard</a>
            <a href="<?php echo $baseUrl; ?>/student/profile.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/student/profile.php') !== false || strpos($_SERVER['SCRIPT_NAME'], '/student/edit-profile.php') !== false ? 'active' : ''; ?>">My Profile</a>
            <a href="<?php echo $baseUrl; ?>/programmes/view.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/programmes/view.php') !== false ? 'active' : ''; ?>">Academic Programmes</a>
            <a href="<?php echo $baseUrl; ?>/enquiries/index.php" class="<?php echo strpos($_SERVER['SCRIPT_NAME'], '/enquiries/') !== false ? 'active' : ''; ?>">My Enquiries</a>
            <a href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
        <?php endif; ?>
    </nav>
</aside>
