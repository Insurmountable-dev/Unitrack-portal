<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';

$enquiryId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$enquiry = null;

if ($enquiryId) {
    if ($_SESSION['role'] === 'admin') {
        $statement = $mysqli->prepare(
            'SELECT e.*, s.registration_number, s.first_name, s.last_name, u.email
             FROM enquiries e
             INNER JOIN students s ON s.student_id = e.student_id
             INNER JOIN users u ON u.user_id = s.user_id
             WHERE e.enquiry_id = ?'
        );
        $statement->bind_param('i', $enquiryId);
    } else {
        require_once __DIR__ . '/../includes/student_helpers.php';
        $student = get_logged_in_student($mysqli);
        $statement = $mysqli->prepare(
            'SELECT e.*, s.registration_number, s.first_name, s.last_name, u.email
             FROM enquiries e
             INNER JOIN students s ON s.student_id = e.student_id
             INNER JOIN users u ON u.user_id = s.user_id
             WHERE e.enquiry_id = ? AND e.student_id = ?'
        );
        $statement->bind_param('ii', $enquiryId, $student['student_id']);
    }
    $statement->execute();
    $enquiry = $statement->get_result()->fetch_assoc();
}

$pageTitle = 'View Enquiry';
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
            <div><p class="eyebrow">Enquiry information</p><h1>Enquiry details</h1></div>
            <a class="button button-secondary" href="index.php"><?php echo icon('chevron-right', 'icon-sm'); ?> Back to enquiries</a>
        </div>
        <section class="panel">
            <?php if ($enquiry): ?>
                <dl class="details-grid">
                    <div><dt>Subject</dt><dd><?php echo e($enquiry['subject']); ?></dd></div>
                    <div><dt>Status</dt><dd><span class="status status-<?php echo e(strtolower(str_replace(' ', '-', $enquiry['status']))); ?>"><?php echo e($enquiry['status']); ?></span></dd></div>
                    <div><dt>Student</dt><dd><?php echo e($enquiry['first_name'] . ' ' . $enquiry['last_name']); ?></dd></div>
                    <div><dt>Registration number</dt><dd><?php echo e($enquiry['registration_number']); ?></dd></div>
                    <div><dt>Submitted</dt><dd><?php echo e(date('d M Y H:i', strtotime($enquiry['created_at']))); ?></dd></div>
                    <div><dt>Email</dt><dd><?php echo e($enquiry['email']); ?></dd></div>
                    <div class="details-full"><dt>Message</dt><dd><?php echo nl2br(e($enquiry['message'])); ?></dd></div>
                </dl>
            <?php else: ?>
                <p class="muted">Enquiry not found or it does not belong to your account.</p>
            <?php endif; ?>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
