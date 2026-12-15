<header class="app-topbar">
    <div>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <span>Student Portal</span>
            <span aria-hidden="true">/</span>
            <span><?php echo e($pageTitle); ?></span>
        </nav>
    </div>
    <div class="app-user">
        <span class="app-user-label">Signed in as</span>
        <strong><?php echo e($_SESSION['email']); ?></strong>
    </div>
    <details class="app-mobile-menu">
        <summary>Menu</summary>
        <nav aria-label="Mobile student navigation">
            <a href="<?php echo $baseUrl; ?>/student/dashboard.php">Dashboard</a>
            <a href="<?php echo $baseUrl; ?>/student/profile.php">My Profile</a>
            <a href="<?php echo $baseUrl; ?>/programmes/view.php">Academic Programmes</a>
            <a href="<?php echo $baseUrl; ?>/enquiries/index.php">My Enquiries</a>
            <a href="<?php echo $baseUrl; ?>/auth/logout.php">Logout</a>
        </nav>
    </details>
</header>
