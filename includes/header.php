<?php
require_once __DIR__ . '/../config/site.php';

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
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/tokens.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/base.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/layout.css">
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>/assets/css/components.css">
</head>
<body class="<?php echo e($bodyClass); ?>">
