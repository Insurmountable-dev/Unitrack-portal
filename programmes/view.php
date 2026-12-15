<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';

$programme = null;

if ($_SESSION['role'] === 'student') {
    require_once __DIR__ . '/../includes/student_helpers.php';
    $student = get_logged_in_student($mysqli);
    if ($student && $student['programme_id']) {
        $statement = $mysqli->prepare(
            'SELECT programme_id, programme_name, programme_code, description, duration
             FROM programmes WHERE programme_id = ?'
        );
        $statement->bind_param('i', $student['programme_id']);
        $statement->execute();
        $programme = $statement->get_result()->fetch_assoc();
    }
} elseif (!empty($_GET['id'])) {
    $programmeId = filter_var($_GET['id'], FILTER_VALIDATE_INT);
    if ($programmeId) {
        $statement = $mysqli->prepare(
            'SELECT programme_id, programme_name, programme_code, description, duration
             FROM programmes WHERE programme_id = ?'
        );
        $statement->bind_param('i', $programmeId);
        $statement->execute();
        $programme = $statement->get_result()->fetch_assoc();
    }
}

$pageTitle = 'Academic Programme';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php if ($_SESSION['role'] === 'admin'): ?>
            <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <?php else: ?>
            <?php require_once __DIR__ . '/../includes/headers/student-header.php'; ?>
        <?php endif; ?>
        <div class="page-header">
            <div>
                <p class="eyebrow">Academic information</p>
                <h1>Academic programme</h1>
            </div>
            <?php if ($_SESSION['role'] === 'student'): ?>
                <a class="button button-secondary" href="../student/dashboard.php"><?php echo icon('layout-dashboard', 'icon-sm'); ?> Student dashboard</a>
            <?php else: ?>
                <a class="button button-secondary" href="index.php"><?php echo icon('book-open', 'icon-sm'); ?> All programmes</a>
            <?php endif; ?>
        </div>
        <section class="panel">
            <?php if ($programme): ?>
                <dl class="details-grid">
                    <div><dt>Course code</dt><dd><strong><?php echo e($programme['programme_code']); ?></strong></dd></div>
                    <div><dt>Programme</dt><dd><?php echo e($programme['programme_name']); ?></dd></div>
                    <div><dt>Duration</dt><dd><?php echo e($programme['duration']); ?></dd></div>
                    <div class="details-full"><dt>Description</dt><dd><?php echo e($programme['description'] ?: 'No description available.'); ?></dd></div>
                </dl>
            <?php else: ?>
                <p class="muted"><?php echo $_SESSION['role'] === 'student' ? 'No academic programme has been assigned to your profile.' : 'Programme not found.'; ?></p>
            <?php endif; ?>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
