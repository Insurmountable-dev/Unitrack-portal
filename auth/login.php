<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];

if (!empty($_SESSION['user_id'])) {
    $dashboardUrl = $_SESSION['role'] === 'admin'
        ? $baseUrl . '/admin/dashboard.php'
        : $baseUrl . '/student/dashboard.php';
    header('Location: ' . $dashboardUrl);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || $password === '') {
            $errors[] = 'Enter a valid email address and password.';
        } else {
            $statement = $mysqli->prepare(
                'SELECT user_id, email, password, role FROM users WHERE email = ?'
            );
            $statement->bind_param('s', $email);
            $statement->execute();
            $result = $statement->get_result();
            $user = $result->fetch_assoc();

            if (!$user || !password_verify($password, $user['password'])) {
                $errors[] = 'Invalid email address or password.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $user['user_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['flash_success'] = 'Welcome to UniTrack Portal.';

                $dashboardUrl = $user['role'] === 'admin'
                    ? $baseUrl . '/admin/dashboard.php'
                    : $baseUrl . '/student/dashboard.php';
                header('Location: ' . $dashboardUrl);
                exit;
            }
        }
    }
}

$pageTitle = 'Login';
$bodyClass = 'auth-page';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="auth-layout">
    <section class="auth-shell" aria-labelledby="login-heading">
        <div class="auth-intro">
            <p class="eyebrow">Student services</p>
            <h2>Access UniTrack</h2>
            <p>Sign in to view your profile, academic programme and department enquiries.</p>
        </div>
        <div class="auth-card">
        <div class="page-header auth-card-header">
            <div>
                <p class="eyebrow">Secure portal login</p>
                <h1 id="login-heading">Sign in</h1>
            </div>
        </div>
        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success">
                <p><?php echo e($_SESSION['flash_success']); ?></p>
            </div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="login.php" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <div class="form-group">
                <label for="email">Email address <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="email" type="email" name="email" maxlength="150" required value="<?php echo e($_POST['email'] ?? ''); ?>">
            </div>
            <div class="form-group">
                <label for="password">Password <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="password" type="password" name="password" maxlength="255" required>
            </div>
            <button type="submit" class="button button-primary button-full"><?php echo icon('shield-check', 'icon-sm'); ?> Sign in</button>
        </form>
        <p class="auth-switch">New student? <a href="register.php">Create an account</a></p>
        </div>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
