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
$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code FROM programmes ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $registrationNumber = trim((string) ($_POST['registration_number'] ?? ''));
        $firstName = trim((string) ($_POST['first_name'] ?? ''));
        $lastName = trim((string) ($_POST['last_name'] ?? ''));
        $gender = trim((string) ($_POST['gender'] ?? ''));
        $dateOfBirth = trim((string) ($_POST['date_of_birth'] ?? ''));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $county = trim((string) ($_POST['county'] ?? ''));
        $address = trim((string) ($_POST['address'] ?? ''));
        $programmeId = $_POST['programme_id'] === '' ? null : (int) $_POST['programme_id'];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
            $errors[] = 'Enter a valid email address.';
        }
        if ($registrationNumber === '' || $firstName === '' || $lastName === '') {
            $errors[] = 'Registration number, first name and last name are required.';
        }
        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $errors[] = 'Select a valid gender.';
        }
        if ($dateOfBirth !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateOfBirth)) {
            $errors[] = 'Enter a valid date of birth.';
        }

        if (!$errors) {
            $emailCheck = $mysqli->prepare(
                'SELECT user_id FROM users WHERE email = ? AND user_id <> ?'
            );
            $emailCheck->bind_param('si', $email, $_SESSION['user_id']);
            $emailCheck->execute();
            $emailCheck->store_result();

            $registrationCheck = $mysqli->prepare(
                'SELECT student_id FROM students WHERE registration_number = ? AND student_id <> ?'
            );
            $registrationCheck->bind_param('si', $registrationNumber, $student['student_id']);
            $registrationCheck->execute();
            $registrationCheck->store_result();

            if ($emailCheck->num_rows > 0) {
                $errors[] = 'That email address is already in use.';
            } elseif ($registrationCheck->num_rows > 0) {
                $errors[] = 'That registration number is already in use.';
            } else {
                $mysqli->begin_transaction();
                try {
                    $emailStatement = $mysqli->prepare(
                        'UPDATE users SET email = ? WHERE user_id = ?'
                    );
                    $emailStatement->bind_param('si', $email, $_SESSION['user_id']);
                    $emailStatement->execute();

                    $updateStatement = $mysqli->prepare(
                        'UPDATE students
                         SET registration_number = ?, first_name = ?, last_name = ?, gender = ?,
                             date_of_birth = NULLIF(?, ""), phone = ?, county = ?, address = ?,
                             programme_id = ?
                         WHERE student_id = ?'
                    );
                    $updateStatement->bind_param(
                        'ssssssssii',
                        $registrationNumber,
                        $firstName,
                        $lastName,
                        $gender,
                        $dateOfBirth,
                        $phone,
                        $county,
                        $address,
                        $programmeId,
                        $student['student_id']
                    );
                    $updateStatement->execute();
                    $mysqli->commit();

                    $_SESSION['email'] = $email;
                    $_SESSION['flash_success'] = 'Profile updated successfully.';
                    header('Location: profile.php');
                    exit;
                } catch (mysqli_sql_exception $exception) {
                    $mysqli->rollback();
                    error_log('UniTrack profile update error: ' . $exception->getMessage());
                    $errors[] = 'Profile could not be updated. Please try again.';
                }
            }
        }

        $student = array_merge($student, [
            'email' => $email,
            'registration_number' => $registrationNumber,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'gender' => $gender,
            'date_of_birth' => $dateOfBirth,
            'phone' => $phone,
            'county' => $county,
            'address' => $address,
            'programme_id' => $programmeId
        ]);
    }
}

$pageTitle = 'Edit Profile';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/student-header.php'; ?>
        <div class="page-header">
            <div>
                <p class="eyebrow">Student profile</p>
                <h1>Edit profile</h1>
            </div>
            <a class="button button-secondary" href="profile.php">Cancel</a>
        </div>

        <?php if ($errors): ?>
            <div class="alert alert-error">
                <?php foreach ($errors as $error): ?>
                    <p><?php echo e($error); ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <section class="panel">
            <form method="post" action="edit-profile.php" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <fieldset class="form-section form-group-full">
                    <legend>Identity and account</legend>
                    <div class="form-grid">
                <div class="form-group">
                    <label for="registration_number">Registration number</label>
                    <input id="registration_number" type="text" name="registration_number" maxlength="50" required value="<?php echo e($student['registration_number']); ?>">
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input id="email" type="email" name="email" maxlength="150" required value="<?php echo e($student['email']); ?>">
                </div>
                    </div>
                </fieldset>
                <fieldset class="form-section form-group-full">
                    <legend>Personal details</legend>
                    <div class="form-grid">
                <div class="form-group">
                    <label for="first_name">First name</label>
                    <input id="first_name" type="text" name="first_name" maxlength="100" required value="<?php echo e($student['first_name']); ?>">
                </div>
                <div class="form-group">
                    <label for="last_name">Last name</label>
                    <input id="last_name" type="text" name="last_name" maxlength="100" required value="<?php echo e($student['last_name']); ?>">
                </div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                            <option value="<?php echo e($gender); ?>" <?php echo $student['gender'] === $gender ? 'selected' : ''; ?>><?php echo e($gender); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="date_of_birth">Date of birth</label>
                    <input id="date_of_birth" type="date" name="date_of_birth" value="<?php echo e($student['date_of_birth']); ?>">
                </div>
                <div class="form-group">
                    <label for="phone">Phone</label>
                    <input id="phone" type="tel" name="phone" maxlength="30" value="<?php echo e($student['phone']); ?>">
                </div>
                <div class="form-group">
                    <label for="county">County</label>
                    <input id="county" type="text" name="county" maxlength="100" value="<?php echo e($student['county']); ?>">
                </div>
                <div class="form-group form-group-full">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" maxlength="255" rows="3"><?php echo e($student['address']); ?></textarea>
                </div>
                    </div>
                </fieldset>
                <fieldset class="form-section form-group-full">
                    <legend>Academic information</legend>
                    <div class="form-grid">
                <div class="form-group form-group-full">
                    <label for="programme_id">Academic programme</label>
                    <select id="programme_id" name="programme_id">
                        <option value="">No programme assigned</option>
                        <?php foreach ($programmes as $programme): ?>
                            <option value="<?php echo (int) $programme['programme_id']; ?>" <?php echo (string) $student['programme_id'] === (string) $programme['programme_id'] ? 'selected' : ''; ?>>
                                <?php echo e($programme['programme_name'] . ' (' . $programme['programme_code'] . ')'); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                    </div>
                </fieldset>
                <div class="form-actions form-group-full">
                    <button type="submit" class="button button-primary"><?php echo icon('circle-check', 'icon-sm'); ?> Save changes</button>
                    <a class="button button-secondary" href="profile.php">Cancel</a>
                </div>
            </form>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
