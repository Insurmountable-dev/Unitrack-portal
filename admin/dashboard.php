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
$resolvedCount = (int) $mysqli->query(
    'SELECT COUNT(*) AS total FROM enquiries WHERE status = "Resolved"'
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
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div>
                <p class="eyebrow">Administration</p>
                <h1>Administrator dashboard</h1>
            </div>
            <a class="button button-primary" href="students.php?action=add"><?php echo icon('plus', 'icon-sm'); ?> Register student</a>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <div class="stat-grid stat-grid-four overview-stat-grid">
            <article class="stat-card stat-card-flex">
                <span>Registered students</span>
                <strong><?php echo $studentCount; ?></strong>
            </article>
            <article class="stat-card stat-card-flex">
                <span>Academic programmes</span>
                <strong><?php echo $programmeCount; ?></strong>
            </article>
            <article class="stat-card stat-card-flex">
                <span>Pending enquiries</span>
                <strong><?php echo $pendingCount; ?></strong>
            </article>
            <article class="stat-card stat-card-flex">
                <span>Resolved enquiries</span>
                <strong><?php echo $resolvedCount; ?></strong>
            </article>
        </div>

        <section class="panel overview-details-panel">
            <div class="panel-header">
                <h2>Recently registered students</h2>
                <a href="students.php">View all students</a>
            </div>
            <?php if ($recentStudents): ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th scope="col">Name</th>
                                <th scope="col">Registration number</th>
                                <th scope="col">Programme</th>
                                <th scope="col">Registered</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentStudents as $student): ?>
                                <tr>
                                    <td><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo e($student['registration_number']); ?></td>
                                    <td><?php echo e($student['programme_name'] ?: 'Not assigned'); ?></td>
                                    <td><?php echo e(date('d M Y', strtotime($student['created_at']))); ?></td>
                                    <td><span class="badge badge-status">Registered</span></td>
                                    <td class="table-actions"><a class="action-link" href="../records/view.php?id=<?php echo (int) $student['student_id']; ?>" aria-label="View student"><?php echo icon('eye', 'icon-sm'); ?> View</a></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No recent registrations</h3>
                    <p>Student records added by an administrator will appear here.</p>
                </div>
            <?php endif; ?>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
