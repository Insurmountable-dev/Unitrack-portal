<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$errors = [];
$success = '';
$form = [
    'email' => '',
    'registration_number' => '',
    'first_name' => '',
    'last_name' => '',
    'gender' => '',
    'date_of_birth' => '',
    'phone' => '',
    'county' => '',
    'address' => '',
    'programme_id' => ''
];

$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code FROM programmes ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        foreach ($form as $field => $value) {
            if (isset($_POST[$field])) {
                $form[$field] = trim((string) $_POST[$field]);
            }
        }

        if (!filter_var($form['email'], FILTER_VALIDATE_EMAIL) || strlen($form['email']) > 150) {
            $errors[] = 'Enter a valid email address.';
        }
        if (strlen($_POST['password'] ?? '') < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        } elseif (($_POST['password'] ?? '') !== ($_POST['confirm_password'] ?? '')) {
            $errors[] = 'Password confirmation does not match.';
        }
        foreach (['registration_number', 'first_name', 'last_name'] as $requiredField) {
            if ($form[$requiredField] === '') {
                $errors[] = 'Registration number, first name and last name are required.';
                break;
            }
        }
        if (!in_array($form['gender'], ['Male', 'Female', 'Other'], true)) {
            $errors[] = 'Select a valid gender.';
        }
        if ($form['date_of_birth'] !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $form['date_of_birth'])) {
            $errors[] = 'Enter a valid date of birth.';
        }
        if ($form['programme_id'] !== '' && filter_var($form['programme_id'], FILTER_VALIDATE_INT) === false) {
            $errors[] = 'Select a valid academic programme.';
        }

        if (!$errors) {
            $email = strtolower($form['email']);
            $emailCheck = $mysqli->prepare('SELECT user_id FROM users WHERE email = ?');
            $emailCheck->bind_param('s', $email);
            $emailCheck->execute();
            $emailCheck->store_result();

            $registrationCheck = $mysqli->prepare(
                'SELECT student_id FROM students WHERE registration_number = ?'
            );
            $registrationCheck->bind_param('s', $form['registration_number']);
            $registrationCheck->execute();
            $registrationCheck->store_result();

            if ($emailCheck->num_rows > 0) {
                $errors[] = 'An account already exists for that email address.';
            } elseif ($registrationCheck->num_rows > 0) {
                $errors[] = 'That registration number is already registered.';
            } else {
                $passwordHash = password_hash($_POST['password'], PASSWORD_DEFAULT);
                $programmeId = $form['programme_id'] !== '' ? (int) $form['programme_id'] : null;

                $mysqli->begin_transaction();
                try {
                    $userStatement = $mysqli->prepare(
                        'INSERT INTO users (email, password, role) VALUES (?, ?, "student")'
                    );
                    $userStatement->bind_param('ss', $email, $passwordHash);
                    $userStatement->execute();
                    $userId = $mysqli->insert_id;

                    $studentStatement = $mysqli->prepare(
                        'INSERT INTO students
                        (user_id, registration_number, first_name, last_name, gender,
                         date_of_birth, phone, county, address, programme_id)
                        VALUES (?, ?, ?, ?, ?, NULLIF(?, ""), ?, ?, ?, ?)'
                    );
                    $studentStatement->bind_param(
                        'issssssssi',
                        $userId,
                        $form['registration_number'],
                        $form['first_name'],
                        $form['last_name'],
                        $form['gender'],
                        $form['date_of_birth'],
                        $form['phone'],
                        $form['county'],
                        $form['address'],
                        $programmeId
                    );
                    $studentStatement->execute();
                    $mysqli->commit();

                    $_SESSION['flash_success'] = 'Registration successful. Please log in.';
                    header('Location: ' . $baseUrl . '/auth/login.php');
                    exit;
                } catch (mysqli_sql_exception $exception) {
                    $mysqli->rollback();
                    error_log('UniTrack registration error: ' . $exception->getMessage());
                    $errors[] = 'Registration could not be completed. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Student Registration';
$bodyClass = 'auth-page';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="auth-layout">
    <section class="auth-card auth-card-wide" aria-labelledby="registration-heading">
        <div class="page-header auth-card-header">
            <div>
                <p class="eyebrow">Student registration</p>
                <h1 id="registration-heading">Create student account</h1>
            </div>
            <a class="button button-secondary" href="login.php">Back to login</a>
        </div>
        <p class="muted">Complete the fields below to register a student profile.</p>
        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <form method="post" action="register.php" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
            <fieldset class="form-section form-group-full">
                <legend>Account details</legend>
                <div class="form-grid">
            <div class="form-group">
                <label for="email">Email <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="email" type="email" name="email" maxlength="150" required value="<?php echo e($form['email']); ?>">
            </div>
            <div class="form-group">
                <label for="registration_number">Registration number <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="registration_number" type="text" name="registration_number" maxlength="50" required value="<?php echo e($form['registration_number']); ?>">
            </div>
                </div>
            </fieldset>
            <fieldset class="form-section form-group-full">
                <legend>Personal information</legend>
                <div class="form-grid">
            <div class="form-group">
                <label for="first_name">First name <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="first_name" type="text" name="first_name" maxlength="100" required value="<?php echo e($form['first_name']); ?>">
            </div>
            <div class="form-group">
                <label for="last_name">Last name <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="last_name" type="text" name="last_name" maxlength="100" required value="<?php echo e($form['last_name']); ?>">
            </div>
            <div class="form-group">
                <label for="gender">Gender <span class="required-mark" aria-hidden="true">*</span></label>
                <select id="gender" name="gender" required>
                    <option value="">Select gender</option>
                    <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                        <option value="<?php echo e($gender); ?>" <?php echo $form['gender'] === $gender ? 'selected' : ''; ?>><?php echo e($gender); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="date_of_birth">Date of birth</label>
                <input id="date_of_birth" type="date" name="date_of_birth" value="<?php echo e($form['date_of_birth']); ?>">
            </div>
            <div class="form-group">
                <label for="phone">Phone</label>
                <input id="phone" type="tel" name="phone" maxlength="30" value="<?php echo e($form['phone']); ?>">
            </div>
            <div class="form-group">
                <label for="county">County</label>
                <input id="county" type="text" name="county" maxlength="100" value="<?php echo e($form['county']); ?>">
            </div>
            <div class="form-group form-group-full">
                <label for="address">Address</label>
                <textarea id="address" name="address" maxlength="255" rows="3"><?php echo e($form['address']); ?></textarea>
            </div>
                </div>
            </fieldset>
            <fieldset class="form-section form-group-full">
                <legend>Academic programme and password</legend>
                <div class="form-grid">
            <div class="form-group form-group-full">
                <label for="programme_id">Academic programme</label>
                <select id="programme_id" name="programme_id">
                    <option value="">Select a programme</option>
                    <?php foreach ($programmes as $programme): ?>
                        <option value="<?php echo (int) $programme['programme_id']; ?>" <?php echo (string) $form['programme_id'] === (string) $programme['programme_id'] ? 'selected' : ''; ?>>
                            <?php echo e($programme['programme_name'] . ' (' . $programme['programme_code'] . ')'); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label for="password">Password <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="password" type="password" name="password" minlength="8" maxlength="255" required>
            </div>
            <div class="form-group">
                <label for="confirm_password">Confirm password <span class="required-mark" aria-hidden="true">*</span></label>
                <input id="confirm_password" type="password" name="confirm_password" minlength="8" maxlength="255" required>
            </div>
                </div>
            </fieldset>
            <div class="form-actions form-group-full">
                <button type="submit" class="button button-primary"><?php echo icon('plus', 'icon-sm'); ?> Create account</button>
                <a class="button button-secondary" href="login.php">Already have an account?</a>
            </div>
        </form>
    </section>
</main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
