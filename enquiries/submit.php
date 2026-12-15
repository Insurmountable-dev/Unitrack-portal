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

$errors = [];
$subject = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $subject = trim((string) ($_POST['subject'] ?? ''));
        $message = trim((string) ($_POST['message'] ?? ''));

        if ($subject === '' || $message === '') {
            $errors[] = 'Subject and message are required.';
        } elseif (strlen($subject) > 150) {
            $errors[] = 'Subject must not exceed 150 characters.';
        } elseif (strlen($message) > 5000) {
            $errors[] = 'Message must not exceed 5000 characters.';
        } else {
            $statement = $mysqli->prepare(
                'INSERT INTO enquiries (student_id, subject, message, status)
                 VALUES (?, ?, ?, "Pending")'
            );
            $statement->bind_param('iss', $student['student_id'], $subject, $message);
            $statement->execute();
            $_SESSION['flash_success'] = 'Enquiry submitted successfully.';
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle = 'Submit Enquiry';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/student-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Student support</p><h1>Submit an enquiry</h1></div>
            <a class="button button-secondary" href="index.php"><?php echo icon('message-square', 'icon-sm'); ?> View enquiries</a>
        </div>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
        <?php endif; ?>
        <section class="panel">
            <form method="post" action="submit.php" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <div class="form-group">
                    <label for="subject">Subject</label>
                    <input id="subject" type="text" name="subject" maxlength="150" required value="<?php echo e($subject); ?>">
                </div>
                <div class="form-group">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" maxlength="5000" rows="7" required><?php echo e($message); ?></textarea>
                </div>
                <div class="form-actions">
                    <button type="submit" class="button button-primary"><?php echo icon('message-square', 'icon-sm'); ?> Submit enquiry</button>
                    <a class="button button-secondary" href="index.php">Cancel</a>
                </div>
            </form>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
