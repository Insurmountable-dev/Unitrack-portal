<?php
require_once __DIR__ . '/includes/auth_check.php';
require_once __DIR__ . '/config/database.php';

$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code, description, duration
     FROM programmes
     ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

$contactErrors = [];
$contactSuccess = '';
$contactForm = [
    'name' => '',
    'email' => '',
    'subject' => '',
    'message' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['contact_form'] ?? '') === '1') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $contactErrors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        foreach ($contactForm as $field => $value) {
            if (isset($_POST[$field])) {
                $contactForm[$field] = trim((string) $_POST[$field]);
            }
        }

        if ($contactForm['name'] === '' || strlen($contactForm['name']) > 150) {
            $contactErrors[] = 'Enter your name.';
        }
        if (!filter_var($contactForm['email'], FILTER_VALIDATE_EMAIL) || strlen($contactForm['email']) > 150) {
            $contactErrors[] = 'Enter a valid email address.';
        }
        if ($contactForm['subject'] === '' || strlen($contactForm['subject']) > 150) {
            $contactErrors[] = 'Enter a subject.';
        }
        if ($contactForm['message'] === '' || strlen($contactForm['message']) > 5000) {
            $contactErrors[] = 'Enter a message of up to 5000 characters.';
        }

        if (!$contactErrors) {
            $statement = $mysqli->prepare(
                'INSERT INTO contact_messages (name, email, subject, message)
                 VALUES (?, ?, ?, ?)'
            );
            $statement->bind_param(
                'ssss',
                $contactForm['name'],
                $contactForm['email'],
                $contactForm['subject'],
                $contactForm['message']
            );
            $statement->execute();

            $contactSuccess = 'Your message has been received. The department will review it.';
            $contactForm = [
                'name' => '',
                'email' => '',
                'subject' => '',
                'message' => ''
            ];
        }
    }
}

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
        <div class="container">
            <div class="section-heading contact-heading">
                <div>
                    <p class="eyebrow">Contact the department</p>
                    <h2>How can we help?</h2>
                </div>
                <p>Send a message or use the department contact details below.</p>
            </div>
            <div class="contact-grid">
                <form method="post" action="#contact" class="contact-form">
                    <input type="hidden" name="contact_form" value="1">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <?php if ($contactSuccess): ?>
                        <div class="alert alert-success"><p><?php echo e($contactSuccess); ?></p></div>
                    <?php endif; ?>
                    <?php if ($contactErrors): ?>
                        <div class="alert alert-danger">
                            <?php foreach ($contactErrors as $error): ?>
                                <p><?php echo e($error); ?></p>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <div class="contact-form-grid">
                        <div class="form-group">
                            <label for="contact-name">Name</label>
                            <input id="contact-name" type="text" name="name" maxlength="150" required value="<?php echo e($contactForm['name']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="contact-email">Email</label>
                            <input id="contact-email" type="email" name="email" maxlength="150" required value="<?php echo e($contactForm['email']); ?>">
                        </div>
                        <div class="form-group form-group-full">
                            <label for="contact-subject">Subject</label>
                            <input id="contact-subject" type="text" name="subject" maxlength="150" required value="<?php echo e($contactForm['subject']); ?>">
                        </div>
                        <div class="form-group form-group-full">
                            <label for="contact-message">Message</label>
                            <textarea id="contact-message" name="message" maxlength="5000" rows="5" required><?php echo e($contactForm['message']); ?></textarea>
                        </div>
                        <div class="form-actions form-group-full">
                            <button type="submit" class="button button-primary"><?php echo icon('message-square', 'icon-sm'); ?> Send message</button>
                        </div>
                    </div>
                </form>
            </div>
            <dl class="contact-details">
                    <div>
                        <?php echo icon('mail', 'icon-md'); ?>
                        <dt>Email</dt>
                        <dd><?php echo e($siteConfig['email']); ?></dd>
                    </div>
                    <div>
                        <?php echo icon('phone', 'icon-md'); ?>
                        <dt>Phone</dt>
                        <dd><?php echo e($siteConfig['phone']); ?></dd>
                    </div>
                    <div>
                        <?php echo icon('map-pin', 'icon-md'); ?>
                        <dt>Address</dt>
                        <dd><?php echo e($siteConfig['address']); ?></dd>
                    </div>
                    <div>
                        <?php echo icon('clock', 'icon-md'); ?>
                        <dt>Office hours</dt>
                        <dd><?php echo e($siteConfig['office_hours']); ?></dd>
                    </div>
            </dl>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
