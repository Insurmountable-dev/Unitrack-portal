<?php
icon_sprite();
$studentName = isset($_SESSION['email']) ? $_SESSION['email'] : 'Student';
$studentInitials = 'ST';
if (isset($mysqli) && !empty($_SESSION['user_id'])) {
    require_once __DIR__ . '/../student_helpers.php';
    $studentRecord = get_logged_in_student($mysqli);
    if ($studentRecord) {
        $studentName = trim($studentRecord['first_name'] . ' ' . $studentRecord['last_name']);
        $initialParts = array_filter([substr($studentRecord['first_name'], 0, 1), substr($studentRecord['last_name'], 0, 1)]);
        $studentInitials = strtoupper(implode('', $initialParts));
    }
}
?>
<header class="stu-header">
    <div class="stu-header-left">
        <label class="stu-menu-button" for="stu-drawer-toggle" aria-label="Open student navigation"><?php echo icon('menu', 'icon-md'); ?></label>
        <label class="stu-collapse-button" for="stu-collapse-toggle" aria-label="Collapse student sidebar"><?php echo icon('chevron-right', 'icon-md'); ?></label>
        <nav class="stu-breadcrumb" aria-label="Breadcrumb">
            <span>Student Portal</span>
            <span aria-hidden="true"><?php echo icon('chevron-right', 'icon-sm'); ?></span>
            <strong><?php echo e($pageTitle); ?></strong>
        </nav>
    </div>
    <details class="stu-profile-menu">
        <summary>
            <span class="stu-avatar" aria-hidden="true"><?php echo e($studentInitials); ?></span>
            <span class="stu-name"><?php echo e($studentName); ?></span>
            <?php echo icon('chevron-down', 'icon-sm'); ?>
        </summary>
        <div class="stu-profile-links">
            <a href="<?php echo $baseUrl; ?>/student/profile.php"><?php echo icon('user', 'icon-sm'); ?> My Profile</a>
            <a href="<?php echo $baseUrl; ?>/auth/logout.php"><?php echo icon('log-out', 'icon-sm'); ?> Logout</a>
        </div>
    </details>
</header>
