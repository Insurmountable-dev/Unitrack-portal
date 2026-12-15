<?php
if (!empty($_SESSION['role']) && $_SESSION['role'] === 'admin') {
    require_once __DIR__ . '/sidebars/admin-sidebar.php';
} else {
    require_once __DIR__ . '/sidebars/student-sidebar.php';
}
