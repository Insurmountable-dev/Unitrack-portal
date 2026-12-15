<?php
require_once __DIR__ . '/../student_helpers.php';
$studentRecord = get_logged_in_student($mysqli);
$studentName = $studentRecord ? trim($studentRecord['first_name'] . ' ' . $studentRecord['last_name']) : $_SESSION['email'];
$initials = 'ST';
if ($studentRecord) {
    $initials = strtoupper(substr($studentRecord['first_name'], 0, 1) . substr($studentRecord['last_name'], 0, 1));
}
$studentScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
?>
<input class="stu-collapse-toggle" type="checkbox" id="stu-collapse-toggle">
<input class="stu-drawer-toggle" type="checkbox" id="stu-drawer-toggle">
<aside class="stu-sidebar" aria-label="Student portal navigation">
    <div class="stu-sidebar-brand">
        <span class="stu-sidebar-mark" aria-hidden="true">UT</span>
        <div>
            <strong><?php echo e($siteConfig['portal_name']); ?></strong>
            <span><?php echo e($siteConfig['university_name']); ?></span>
        </div>
    </div>
    <nav class="stu-sidebar-nav">
        <p class="stu-sidebar-label">Main</p>
        <a class="<?php echo strpos($studentScript, '/student/dashboard.php') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/student/dashboard.php"><?php echo icon('layout-dashboard', 'icon-md'); ?><span>Dashboard</span></a>
        <a class="<?php echo strpos($studentScript, '/student/profile.php') !== false || strpos($studentScript, '/student/edit-profile.php') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/student/profile.php"><?php echo icon('user', 'icon-md'); ?><span>My Profile</span></a>
        <p class="stu-sidebar-label">Academics</p>
        <a class="<?php echo strpos($studentScript, '/programmes/') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/programmes/view.php"><?php echo icon('graduation-cap', 'icon-md'); ?><span>Academic Programmes</span></a>
        <p class="stu-sidebar-label">Support</p>
        <a class="<?php echo strpos($studentScript, '/enquiries/') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/enquiries/index.php"><?php echo icon('message-square', 'icon-md'); ?><span>My Enquiries</span></a>
    </nav>
    <div class="stu-sidebar-user">
        <span class="stu-sidebar-avatar" aria-hidden="true"><?php echo e($initials); ?></span>
        <div>
            <strong><?php echo e($studentName); ?></strong>
            <span>Student</span>
        </div>
        <a class="stu-sidebar-logout" href="<?php echo $baseUrl; ?>/auth/logout.php" aria-label="Logout"><?php echo icon('log-out', 'icon-md'); ?></a>
    </div>
    <label class="stu-sidebar-backdrop" for="stu-drawer-toggle" aria-label="Close student navigation"></label>
</aside>
