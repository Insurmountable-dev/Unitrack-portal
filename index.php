<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$programmeCount = (int) $mysqli->query(
    'SELECT COUNT(*) AS total FROM programmes'
)->fetch_assoc()['total'];
$studentCount = (int) $mysqli->query(
    'SELECT COUNT(*) AS total FROM students'
)->fetch_assoc()['total'];

$pageTitle = 'University Student Information Management';
$bodyClass = 'home-page';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main>
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="container">
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>
    <section class="hero">
        <div class="container hero-inner">
            <div class="hero-copy">
                <p class="eyebrow">University Information Services</p>
                <h1>Manage your university journey with clarity.</h1>
                <p>UniTrack Portal connects students with academic programmes, personal records and department enquiries in one secure portal.</p>
                <?php if (empty($_SESSION['user_id'])): ?>
                    <div class="hero-actions">
                        <a class="button button-primary" href="<?php echo $baseUrl; ?>/auth/register.php">Register as a student</a>
                        <a class="button button-light" href="<?php echo $baseUrl; ?>/auth/login.php">Sign in</a>
                    </div>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <a class="button button-primary" href="<?php echo $baseUrl; ?>/admin/dashboard.php">Open admin dashboard</a>
                <?php else: ?>
                    <a class="button button-primary" href="<?php echo $baseUrl; ?>/student/dashboard.php">Open student dashboard</a>
                <?php endif; ?>
            </div>
            <div class="hero-panel" aria-label="Portal overview">
                <p>Portal overview</p>
                <strong><?php echo $studentCount; ?></strong>
                <span>registered students</span>
                <hr>
                <strong><?php echo $programmeCount; ?></strong>
                <span>academic programmes</span>
            </div>
        </div>
    </section>
    <section class="container feature-section">
        <h2>University services</h2>
        <div class="feature-grid">
            <article class="feature-card">
                <h3>Student records</h3>
                <p>Maintain accurate personal and academic student information.</p>
            </article>
            <article class="feature-card">
                <h3>Academic programmes</h3>
                <p>Explore programmes, codes and available study information.</p>
            </article>
            <article class="feature-card">
                <h3>Department enquiries</h3>
                <p>Submit questions and track responses through the university portal.</p>
            </article>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
