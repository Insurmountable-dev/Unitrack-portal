<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('student');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/student_helpers.php';

$student = get_logged_in_student($mysqli);
if (!$student) {
    session_destroy();
    header('Location: ' . $baseUrl . '/auth/login.php');
    exit;
}

$pageTitle = 'My Profile';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/student-header.php'; ?>
        <div class="page-header">
            <div>
                <p class="eyebrow">Student profile</p>
                <h1>Personal information</h1>
            </div>
            <a class="button button-primary" href="edit-profile.php"><?php echo icon('pencil', 'icon-sm'); ?> Edit profile</a>
        </div>

        <section class="panel">
            <dl class="details-grid">
                <div><dt>Registration number</dt><dd><?php echo e($student['registration_number']); ?></dd></div>
                <div><dt>Full name</dt><dd><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></dd></div>
                <div><dt>Email</dt><dd><?php echo e($student['email']); ?></dd></div>
                <div><dt>Gender</dt><dd><?php echo e($student['gender']); ?></dd></div>
                <div><dt>Date of birth</dt><dd><?php echo $student['date_of_birth'] ? e(date('d M Y', strtotime($student['date_of_birth']))) : 'Not provided'; ?></dd></div>
                <div><dt>Phone</dt><dd><?php echo e($student['phone'] ?: 'Not provided'); ?></dd></div>
                <div><dt>County</dt><dd><?php echo e($student['county'] ?: 'Not provided'); ?></dd></div>
                <div><dt>Address</dt><dd><?php echo e($student['address'] ?: 'Not provided'); ?></dd></div>
                <div><dt>Programme</dt><dd><?php echo e($student['programme_name'] ?: 'Not assigned'); ?></dd></div>
                <div><dt>Course code</dt><dd><?php echo e($student['programme_code'] ?: 'Not assigned'); ?></dd></div>
            </dl>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
