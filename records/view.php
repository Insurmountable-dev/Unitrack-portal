<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$studentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$student = null;

if ($studentId) {
    $statement = $mysqli->prepare(
        'SELECT s.*, u.email, p.programme_name, p.programme_code
         FROM students s
         INNER JOIN users u ON u.user_id = s.user_id
         LEFT JOIN programmes p ON p.programme_id = s.programme_id
         WHERE s.student_id = ?'
    );
    $statement->bind_param('i', $studentId);
    $statement->execute();
    $student = $statement->get_result()->fetch_assoc();
}

$pageTitle = 'View Student';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Student record</p><h1>Individual student information</h1></div>
            <div class="page-actions">
                <a class="button button-primary" href="edit.php?id=<?php echo (int) $studentId; ?>"><?php echo icon('pencil', 'icon-sm'); ?> Edit</a>
                <a class="button button-secondary" href="../admin/students.php"><?php echo icon('chevron-right', 'icon-sm'); ?> Back</a>
            </div>
        </div>
        <section class="panel">
            <?php if ($student): ?>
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
            <?php else: ?>
                <p class="muted">Student record not found.</p>
            <?php endif; ?>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
