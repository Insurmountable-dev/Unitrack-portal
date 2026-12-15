<?php icon_sprite(); ?>
<header class="auth-header">
    <div class="auth-header-inner">
        <a class="auth-brand" href="<?php echo $baseUrl; ?>/index.php" aria-label="<?php echo e($siteConfig['portal_name']); ?> homepage">
            <span class="auth-brand-mark" aria-hidden="true">UT</span>
            <span><?php echo e($siteConfig['portal_name']); ?></span>
        </a>
        <a class="auth-back-link" href="<?php echo $baseUrl; ?>/index.php"><?php echo icon('chevron-right', 'icon-sm'); ?> Back to website</a>
    </div>
</header>
