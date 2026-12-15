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

$enquiryStatement = $mysqli->prepare(
    'SELECT COUNT(*) AS total FROM enquiries WHERE student_id = ?'
);
$enquiryStatement->bind_param('i', $student['student_id']);
$enquiryStatement->execute();
$enquiryCount = (int) $enquiryStatement->get_result()->fetch_assoc()['total'];

$pendingStatement = $mysqli->prepare(
    'SELECT COUNT(*) AS total FROM enquiries WHERE student_id = ? AND status = "Pending"'
);
$pendingStatement->bind_param('i', $student['student_id']);
$pendingStatement->execute();
$pendingCount = (int) $pendingStatement->get_result()->fetch_assoc()['total'];

$recentStatement = $mysqli->prepare(
    'SELECT enquiry_id, subject, status, created_at
     FROM enquiries WHERE student_id = ? ORDER BY created_at DESC LIMIT 5'
);
$recentStatement->bind_param('i', $student['student_id']);
$recentStatement->execute();
$recentEnquiries = $recentStatement->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Student Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/student-header.php'; ?>
        <div class="page-header">
            <div>
                <p class="eyebrow">Student portal</p>
                <h1>Welcome back, <?php echo e($student['first_name']); ?></h1>
            </div>
            <a class="button button-primary" href="edit-profile.php"><?php echo icon('pencil', 'icon-sm'); ?> Edit profile</a>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <div class="stat-grid student-stat-grid">
            <article class="stat-card student-stat-card student-stat-registration">
                <span>Registration number</span>
                <strong class="stat-registration-value"><?php echo e($student['registration_number']); ?></strong>
            </article>
            <article class="stat-card student-stat-card">
                <span>Total enquiries</span>
                <strong><?php echo $enquiryCount; ?></strong>
            </article>
            <article class="stat-card student-stat-card">
                <span>Pending enquiries</span>
                <strong><?php echo $pendingCount; ?></strong>
            </article>
        </div>

        <section class="panel student-programme-panel">
            <div class="panel-header">
                <h2>Academic programme</h2>
                <a href="../programmes/view.php">View programme</a>
            </div>
            <?php if ($student['programme_name']): ?>
                <div class="account-summary">
                    <div>
                        <span class="detail-label">Programme</span>
                        <strong><?php echo e($student['programme_name']); ?></strong>
                    </div>
                    <div>
                        <span class="detail-label">Course code</span>
                        <strong><?php echo e($student['programme_code']); ?></strong>
                    </div>
                    <div>
                        <span class="detail-label">Duration</span>
                        <strong><?php echo e($student['duration']); ?></strong>
                    </div>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No programme assigned</h3>
                    <p>Your academic programme information will appear here when it is assigned.</p>
                </div>
            <?php endif; ?>
        </section>

        <section class="panel student-enquiries-panel">
            <div class="panel-header">
                <h2>Recent enquiries</h2>
                <a href="../enquiries/index.php">View all</a>
            </div>
            <?php if ($recentEnquiries): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Subject</th>
                                <th scope="col">Status</th>
                                <th scope="col">Submitted</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentEnquiries as $enquiry): ?>
                                <tr>
                                    <td><?php echo e($enquiry['subject']); ?></td>
                                    <td><span class="status status-<?php echo e(strtolower(str_replace(' ', '-', $enquiry['status']))); ?>"><?php echo e($enquiry['status']); ?></span></td>
                                    <td><?php echo e(date('d M Y', strtotime($enquiry['created_at']))); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No enquiries submitted</h3>
                    <p>Department questions and requests you submit will appear here.</p>
                    <a class="button button-secondary" href="../enquiries/submit.php"><?php echo icon('message-square', 'icon-sm'); ?> Submit an enquiry</a>
                </div>
            <?php endif; ?>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
