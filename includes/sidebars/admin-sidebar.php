<?php
$pendingCount = (int) $mysqli->query(
    'SELECT COUNT(*) AS total FROM enquiries WHERE status = "Pending"'
)->fetch_assoc()['total'];
$adminScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$adminInitials = 'AD';
?>
<input class="adm-collapse-toggle" type="checkbox" id="adm-collapse-toggle">
<input class="adm-drawer-toggle" type="checkbox" id="adm-drawer-toggle">
<aside class="adm-sidebar" aria-label="Administrator portal navigation">
    <div class="adm-sidebar-brand">
        <span class="adm-sidebar-mark" aria-hidden="true">UT</span>
        <div>
            <strong><?php echo e($siteConfig['portal_name']); ?></strong>
            <span><?php echo e($siteConfig['university_name']); ?></span>
        </div>
    </div>
    <nav class="adm-sidebar-nav">
        <p class="adm-sidebar-label">Overview</p>
        <a class="<?php echo strpos($adminScript, '/admin/dashboard.php') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/admin/dashboard.php"><?php echo icon('layout-dashboard', 'icon-md'); ?><span>Overview</span></a>
        <p class="adm-sidebar-label">Management</p>
        <a class="<?php echo strpos($adminScript, '/admin/students.php') !== false || strpos($adminScript, '/records/') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/admin/students.php"><?php echo icon('users', 'icon-md'); ?><span>Students</span></a>
        <a class="<?php echo strpos($adminScript, '/programmes/') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/programmes/index.php"><?php echo icon('book-open', 'icon-md'); ?><span>Programmes</span></a>
        <p class="adm-sidebar-label">Support</p>
        <a class="<?php echo strpos($adminScript, '/enquiries/') !== false ? 'active' : ''; ?>" href="<?php echo $baseUrl; ?>/enquiries/index.php"><?php echo icon('clipboard-list', 'icon-md'); ?><span>Enquiries</span><?php if ($pendingCount > 0): ?><span class="adm-sidebar-count"><?php echo $pendingCount; ?></span><?php endif; ?></a>
    </nav>
    <div class="adm-sidebar-user">
        <span class="adm-sidebar-avatar" aria-hidden="true"><?php echo e($adminInitials); ?></span>
        <div>
            <strong><?php echo e($_SESSION['email']); ?></strong>
            <span>Administrator</span>
        </div>
        <a class="adm-sidebar-logout" href="<?php echo $baseUrl; ?>/auth/logout.php" aria-label="Logout"><?php echo icon('log-out', 'icon-md'); ?></a>
    </div>
    <label class="adm-sidebar-backdrop" for="adm-drawer-toggle" aria-label="Close administrator navigation"></label>
</aside>
