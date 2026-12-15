<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$studentCount = (int) $mysqli->query('SELECT COUNT(*) AS total FROM students')->fetch_assoc()['total'];
$programmeCount = (int) $mysqli->query('SELECT COUNT(*) AS total FROM programmes')->fetch_assoc()['total'];
$enquiryCount = (int) $mysqli->query('SELECT COUNT(*) AS total FROM enquiries')->fetch_assoc()['total'];
$pendingCount = (int) $mysqli->query(
    'SELECT COUNT(*) AS total FROM enquiries WHERE status = "Pending"'
)->fetch_assoc()['total'];

$recentStudents = $mysqli->query(
    'SELECT s.student_id, s.registration_number, s.first_name, s.last_name,
            s.created_at, p.programme_name
     FROM students s
     LEFT JOIN programmes p ON p.programme_id = s.programme_id
     ORDER BY s.created_at DESC LIMIT 5'
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Administrator Dashboard';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <div class="page-heading">
            <div>
                <p class="eyebrow">Administration</p>
                <h1>Administrator dashboard</h1>
            </div>
            <a class="button button-primary" href="students.php?action=add">Register student</a>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <div class="stat-grid stat-grid-four">
            <article class="stat-card"><span>Registered students</span><strong><?php echo $studentCount; ?></strong></article>
            <article class="stat-card"><span>Academic programmes</span><strong><?php echo $programmeCount; ?></strong></article>
            <article class="stat-card"><span>Total enquiries</span><strong><?php echo $enquiryCount; ?></strong></article>
            <article class="stat-card"><span>Pending enquiries</span><strong><?php echo $pendingCount; ?></strong></article>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h2>Recently registered students</h2>
                <a href="students.php">View all students</a>
            </div>
            <?php if ($recentStudents): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>Registration number</th><th>Name</th><th>Programme</th><th>Registered</th><th>Action</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentStudents as $student): ?>
                                <tr>
                                    <td><?php echo e($student['registration_number']); ?></td>
                                    <td><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo e($student['programme_name'] ?: 'Not assigned'); ?></td>
                                    <td><?php echo e(date('d M Y', strtotime($student['created_at']))); ?></td>
                                    <td><a href="../records/view.php?id=<?php echo (int) $student['student_id']; ?>">View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="muted">No student records have been registered.</p>
            <?php endif; ?>
        </section>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
