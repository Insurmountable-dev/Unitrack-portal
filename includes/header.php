<?php
require_once __DIR__ . '/../config/site.php';
require_once __DIR__ . '/icons.php';

if (!isset($pageTitle)) {
    $pageTitle = 'UniTrack Portal';
}

$scriptPath = str_replace('\\', '/', $_SERVER['SCRIPT_NAME']);
$area = 'public';
if (strpos($scriptPath, '/auth/') !== false) {
    $area = 'auth';
} elseif (!empty($_SESSION['role']) && ($_SESSION['role'] === 'student' || $_SESSION['role'] === 'admin')) {
    $area = $_SESSION['role'] === 'admin' ? 'admin' : 'student';
}

$bodyClass = $area . '-page';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | <?php echo e($siteConfig['portal_name']); ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/tokens.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/base.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/layout-public.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/layout-auth.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/layout-app.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/components.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/responsive.css">
</head>
<body class="<?php echo e($bodyClass); ?>">
<?php
if ($area === 'auth') {
    require_once __DIR__ . '/headers/auth-header.php';
} else {
    if ($area === 'public') {
        require_once __DIR__ . '/headers/public-header.php';
    }
}
?>
