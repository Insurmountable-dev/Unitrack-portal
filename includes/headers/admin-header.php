<?php
icon_sprite();
$adminName = isset($_SESSION['email']) ? $_SESSION['email'] : 'Administrator';
$adminInitials = 'AD';
$adminScript = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$isAdminOverview = strpos($adminScript, '/admin/dashboard.php') !== false;
?>
<header class="adm-header">
    <div class="adm-header-accent"></div>
    <div class="adm-header-left">
        <label class="adm-menu-button" for="adm-drawer-toggle" aria-label="Open administrator navigation"><?php echo icon('menu', 'icon-md'); ?></label>
        <label class="adm-collapse-button" for="adm-collapse-toggle" aria-label="Collapse administrator sidebar"><?php echo icon('chevron-right', 'icon-md'); ?></label>
        <span class="adm-role-badge"><?php echo icon('shield-check', 'icon-sm'); ?> Administrator</span>
        <?php if (!$isAdminOverview): ?>
            <a class="adm-back-link" href="<?php echo $baseUrl; ?>/admin/dashboard.php"><?php echo icon('chevron-right', 'icon-sm'); ?> Back to Overview</a>
        <?php endif; ?>
    </div>
    <form class="adm-search" method="get" action="<?php echo $baseUrl; ?>/admin/students.php" role="search">
        <?php echo icon('search', 'icon-sm'); ?>
        <label class="visually-hidden" for="adm-global-search">Search students</label>
        <input id="adm-global-search" type="search" name="search" placeholder="Search students">
    </form>
    <div class="adm-account">
        <span class="adm-avatar" aria-hidden="true"><?php echo e($adminInitials); ?></span>
        <span class="adm-name"><?php echo e($adminName); ?></span>
    </div>
</header>
