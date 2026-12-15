<?php
if (!isset($pageTitle)) {
    $pageTitle = 'UniTrack Portal';
}
if (!isset($bodyClass)) {
    $bodyClass = '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($pageTitle); ?> | UniTrack Portal</title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/style.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/auth.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/dashboard.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/responsive.css">
</head>
<body class="<?php echo e($bodyClass); ?>">
