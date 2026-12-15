<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$studentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$student = null;

if ($studentId) {
    $statement = $mysqli->prepare(
        'SELECT s.student_id, s.user_id, s.registration_number,
                s.first_name, s.last_name, u.email
         FROM students s INNER JOIN users u ON u.user_id = s.user_id
         WHERE s.student_id = ?'
    );
    $statement->bind_param('i', $studentId);
    $statement->execute();
    $student = $statement->get_result()->fetch_assoc();
}

if (!$student) {
    $_SESSION['flash_success'] = 'Student record not found.';
    header('Location: ../admin/students.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $mysqli->begin_transaction();
        try {
            $deleteStudent = $mysqli->prepare('DELETE FROM students WHERE student_id = ?');
            $deleteStudent->bind_param('i', $studentId);
            $deleteStudent->execute();

            $deleteUser = $mysqli->prepare('DELETE FROM users WHERE user_id = ?');
            $deleteUser->bind_param('i', $student['user_id']);
            $deleteUser->execute();
            $mysqli->commit();

            $_SESSION['flash_success'] = 'Student record deleted successfully.';
            header('Location: ../admin/students.php');
            exit;
        } catch (mysqli_sql_exception $exception) {
            $mysqli->rollback();
            error_log('UniTrack student deletion error: ' . $exception->getMessage());
            $errors[] = 'The student record could not be deleted.';
        }
    }
}

$pageTitle = 'Delete Student';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Confirm deletion</p><h1>Delete student record</h1></div>
        </div>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
        <?php endif; ?>
        <section class="panel danger-panel">
            <p>Are you sure you want to permanently delete this student?</p>
            <dl class="details-grid">
                <div><dt>Name</dt><dd><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></dd></div>
                <div><dt>Registration number</dt><dd><?php echo e($student['registration_number']); ?></dd></div>
                <div><dt>Email</dt><dd><?php echo e($student['email']); ?></dd></div>
            </dl>
            <form method="post" action="delete.php?id=<?php echo (int) $studentId; ?>" class="form-actions delete-actions">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <button type="submit" class="button button-danger"><?php echo icon('trash-2', 'icon-sm'); ?> Yes, delete student</button>
                <a class="button button-secondary" href="../admin/students.php">Cancel</a>
            </form>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
