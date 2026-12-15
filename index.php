<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code, description, duration
     FROM programmes
     ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'University Student Information Management';
$bodyClass = 'home-page';
require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/includes/navbar.php';
?>
<main class="public-main">
    <?php if (!empty($_SESSION['flash_success'])): ?>
        <div class="container">
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
        </div>
        <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <section class="hero">
        <div class="container hero-grid">
            <div class="hero-content">
                <p class="eyebrow hero-eyebrow"><?php echo e($siteConfig['department_name']); ?></p>
                <h1>Build knowledge. Advance your future.</h1>
                <p class="hero-description">
                    <?php echo e($siteConfig['tagline']); ?> UniTrack Portal provides secure access to academic programmes, student records and department services.
                </p>
                <?php if (empty($_SESSION['user_id'])): ?>
                    <div class="hero-actions">
                        <a class="button button-primary" href="<?php echo $baseUrl; ?>/auth/login.php">Student Portal</a>
                        <a class="button button-secondary" href="#programmes">Explore programmes</a>
                    </div>
                <?php elseif ($_SESSION['role'] === 'admin'): ?>
                    <a class="button button-primary" href="<?php echo $baseUrl; ?>/admin/dashboard.php">Open admin dashboard</a>
                <?php else: ?>
                    <a class="button button-primary" href="<?php echo $baseUrl; ?>/student/dashboard.php">Open student dashboard</a>
                <?php endif; ?>
            </div>
            <div class="hero-academic-panel" aria-label="Department overview">
                <p class="eyebrow">Department overview</p>
                <h2><?php echo e($siteConfig['university_name']); ?></h2>
                <p><?php echo e($siteConfig['department_name']); ?></p>
                <ul>
                    <li>Academic programme information</li>
                    <li>Student record services</li>
                    <li>Department enquiry support</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="public-section" id="about">
        <div class="container section-grid">
            <div>
                <p class="eyebrow">About the department</p>
                <h2><?php echo e($siteConfig['department_name']); ?></h2>
            </div>
            <div class="section-copy">
                <p>
                    <?php echo e($siteConfig['department_name']); ?> supports students with clear access to academic information, programme resources and departmental communication.
                </p>
                <p>
                    UniTrack Portal brings these services together in one organised, secure environment for the university community.
                </p>
            </div>
        </div>
    </section>

    <section class="public-section public-section-muted" id="programmes">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Academic programmes</p>
                    <h2>Explore your study options</h2>
                </div>
                <?php if (!empty($_SESSION['user_id']) && $_SESSION['role'] === 'student'): ?>
                    <a class="button button-secondary" href="<?php echo $baseUrl; ?>/programmes/view.php">My programme</a>
                <?php endif; ?>
            </div>

            <?php if ($programmes): ?>
                <div class="programmes-grid">
                    <?php foreach ($programmes as $programme): ?>
                        <article class="programme-card">
                            <p class="programme-code"><span>Course code</span> <?php echo e($programme['programme_code']); ?></p>
                            <h3><?php echo e($programme['programme_name']); ?></h3>
                            <p><?php echo e($programme['description'] ?: 'Programme information is available from the department.'); ?></p>
                            <p class="programme-duration">Duration: <?php echo e($programme['duration']); ?></p>
                            <?php if (!empty($_SESSION['user_id'])): ?>
                                <?php if ($_SESSION['role'] === 'admin'): ?>
                                    <a class="text-link" href="<?php echo $baseUrl; ?>/programmes/view.php?id=<?php echo (int) $programme['programme_id']; ?>">View programme</a>
                                <?php endif; ?>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <h3>No programmes published</h3>
                    <p>Academic programme information will appear here when it is added by an administrator.</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="public-section">
        <div class="container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">Student services</p>
                    <h2>Support throughout your studies</h2>
                </div>
            </div>
            <div class="feature-grid">
                <article class="feature-card">
                    <p class="feature-label">Records</p>
                    <h3>Personal information</h3>
                    <p>View and maintain accurate student and contact details.</p>
                </article>
                <article class="feature-card">
                    <p class="feature-label">Academics</p>
                    <h3>Programme information</h3>
                    <p>Review academic programme details and study duration.</p>
                </article>
                <article class="feature-card">
                    <p class="feature-label">Support</p>
                    <h3>Department enquiries</h3>
                    <p>Submit questions and monitor each enquiry's progress.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="public-section contact-section" id="contact">
        <div class="container contact-grid">
            <div>
                <p class="eyebrow">Contact the department</p>
                <h2>How can we help?</h2>
                <p>Use the department contact information below or sign in to submit a student enquiry.</p>
            </div>
            <dl class="contact-details">
                <div>
                    <dt>Email</dt>
                    <dd><?php echo icon('mail', 'icon-sm'); ?> <?php echo e($siteConfig['email']); ?></dd>
                </div>
                <div>
                    <dt>Phone</dt>
                    <dd><?php echo icon('phone', 'icon-sm'); ?> <?php echo e($siteConfig['phone']); ?></dd>
                </div>
                <div>
                    <dt>Address</dt>
                    <dd><?php echo icon('map-pin', 'icon-sm'); ?> <?php echo e($siteConfig['address']); ?></dd>
                </div>
                <div>
                    <dt>Office hours</dt>
                    <dd><?php echo icon('clock', 'icon-sm'); ?> <?php echo e($siteConfig['office_hours']); ?></dd>
                </div>
            </dl>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
