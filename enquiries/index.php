<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_login();
require_once __DIR__ . '/../config/database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $_SESSION['role'] === 'admin') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $enquiryId = filter_var($_POST['enquiry_id'] ?? null, FILTER_VALIDATE_INT);
        $status = trim((string) ($_POST['status'] ?? ''));
        if (!$enquiryId || !in_array($status, ['Pending', 'In Progress', 'Resolved'], true)) {
            $errors[] = 'Select a valid enquiry status.';
        } else {
            $statement = $mysqli->prepare(
                'UPDATE enquiries SET status = ? WHERE enquiry_id = ?'
            );
            $statement->bind_param('si', $status, $enquiryId);
            $statement->execute();
            $_SESSION['flash_success'] = 'Enquiry status updated successfully.';
            header('Location: index.php');
            exit;
        }
    }
}

if ($_SESSION['role'] === 'admin') {
    $enquiries = $mysqli->query(
        'SELECT e.enquiry_id, e.subject, e.message, e.status, e.created_at,
                s.registration_number, s.first_name, s.last_name
         FROM enquiries e
         INNER JOIN students s ON s.student_id = e.student_id
         ORDER BY e.created_at DESC'
    )->fetch_all(MYSQLI_ASSOC);
} else {
    require_once __DIR__ . '/../includes/student_helpers.php';
    $student = get_logged_in_student($mysqli);
    $statement = $mysqli->prepare(
        'SELECT enquiry_id, subject, message, status, created_at
         FROM enquiries WHERE student_id = ? ORDER BY created_at DESC'
    );
    $statement->bind_param('i', $student['student_id']);
    $statement->execute();
    $enquiries = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = 'Enquiries';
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
            <div><p class="eyebrow">Student services</p><h1><?php echo $_SESSION['role'] === 'admin' ? 'Student enquiries' : 'My enquiries'; ?></h1></div>
            <?php if ($_SESSION['role'] === 'student'): ?>
                <a class="button button-primary" href="submit.php"><?php echo icon('plus', 'icon-sm'); ?> Submit enquiry</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success"><p><?php echo e($_SESSION['flash_success']); ?></p></div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <section class="panel">
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <?php if ($_SESSION['role'] === 'admin'): ?><th scope="col">Student</th><?php endif; ?>
                            <th scope="col">Subject</th><th scope="col">Message</th><th scope="col">Status</th><th scope="col">Submitted</th><th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($enquiries as $enquiry): ?>
                            <tr>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <td>
                                        <?php echo e($enquiry['first_name'] . ' ' . $enquiry['last_name']); ?>
                                        <div class="muted"><?php echo e($enquiry['registration_number']); ?></div>
                                    </td>
                                <?php endif; ?>
                                <td><?php echo e($enquiry['subject']); ?></td>
                                <td class="message-preview"><?php echo e(strlen($enquiry['message']) > 100 ? substr($enquiry['message'], 0, 100) . '...' : $enquiry['message']); ?></td>
                                <td><span class="status status-<?php echo e(strtolower(str_replace(' ', '-', $enquiry['status']))); ?>"><?php echo e($enquiry['status']); ?></span></td>
                                <td><?php echo e(date('d M Y', strtotime($enquiry['created_at']))); ?></td>
                                <td>
                                    <a class="action-link" href="view.php?id=<?php echo (int) $enquiry['enquiry_id']; ?>" aria-label="View enquiry"><?php echo icon('eye', 'icon-sm'); ?> View</a>
                                    <?php if ($_SESSION['role'] === 'admin'): ?>
                                        <form method="post" action="index.php" class="inline-status-form">
                                            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                                            <input type="hidden" name="enquiry_id" value="<?php echo (int) $enquiry['enquiry_id']; ?>">
                                            <label class="visually-hidden" for="status-<?php echo (int) $enquiry['enquiry_id']; ?>">Status</label>
                                            <select id="status-<?php echo (int) $enquiry['enquiry_id']; ?>" name="status">
                                                <?php foreach (['Pending', 'In Progress', 'Resolved'] as $status): ?>
                                                    <option value="<?php echo e($status); ?>" <?php echo $enquiry['status'] === $status ? 'selected' : ''; ?>><?php echo e($status); ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="button button-secondary"><?php echo icon('circle-check', 'icon-sm'); ?> Update</button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$enquiries): ?>
                            <tr>
                                <td colspan="<?php echo $_SESSION['role'] === 'admin' ? '6' : '5'; ?>">
                                    <div class="empty-state">
                                        <h3>No enquiries found</h3>
                                        <p><?php echo $_SESSION['role'] === 'admin' ? 'Student enquiries will appear here when submitted.' : 'Department enquiries you submit will appear here.'; ?></p>
                                    </div>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
