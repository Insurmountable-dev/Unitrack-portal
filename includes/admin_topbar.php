<header class="app-topbar">
    <div>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <span>Administration</span>
            <span aria-hidden="true">/</span>
            <span><?php echo e($pageTitle); ?></span>
        </nav>
    </div>
    <div class="app-user">
        <span class="app-user-label">Signed in as administrator</span>
        <strong><?php echo e($_SESSION['email']); ?></strong>
    </div>
    <details class="app-mobile-menu">
        <summary>Menu</summary>
        <nav aria-label="Mobile administrator navigation">
            <a href="<?php echo $baseUrl; ?>/admin/dashboard.php">Overview</a>
            <a href="<?php echo $baseUrl; ?>/admin/students.php">Student Management</a>
            <a href="<?php echo $baseUrl; ?>/programmes/index.php">Academic Programmes</a>
            <a href="<?php echo $baseUrl; ?>/enquiries/index.php">Student Enquiries</a>
            <a href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
        </nav>
    </details>
</header>
