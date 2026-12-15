<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$studentId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$errors = [];
$student = null;

if ($studentId) {
    $statement = $mysqli->prepare(
        'SELECT s.*, u.email
         FROM students s INNER JOIN users u ON u.user_id = s.user_id
         WHERE s.student_id = ?'
    );
    $statement->bind_param('i', $studentId);
    $statement->execute();
    $student = $statement->get_result()->fetch_assoc();
}

if (!$student) {
    $_SESSION['flash_success'] = 'Student record not found.';
    header('Location: ../admin/students.php');
    exit;
}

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

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Enter a valid email address.';
        }
        if ($registrationNumber === '' || $firstName === '' || $lastName === '') {
            $errors[] = 'Registration number, first name and last name are required.';
        }
        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $errors[] = 'Select a valid gender.';
        }

        if (!$errors) {
            $emailCheck = $mysqli->prepare('SELECT user_id FROM users WHERE email = ? AND user_id <> ?');
            $emailCheck->bind_param('si', $email, $student['user_id']);
            $emailCheck->execute();
            $emailCheck->store_result();
            $registrationCheck = $mysqli->prepare(
                'SELECT student_id FROM students WHERE registration_number = ? AND student_id <> ?'
            );
            $registrationCheck->bind_param('si', $registrationNumber, $studentId);
            $registrationCheck->execute();
            $registrationCheck->store_result();

            if ($emailCheck->num_rows > 0) {
                $errors[] = 'That email address is already in use.';
            } elseif ($registrationCheck->num_rows > 0) {
                $errors[] = 'That registration number is already in use.';
            } else {
                $mysqli->begin_transaction();
                try {
                    $emailStatement = $mysqli->prepare('UPDATE users SET email = ? WHERE user_id = ?');
                    $emailStatement->bind_param('si', $email, $student['user_id']);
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
                        $studentId
                    );
                    $updateStatement->execute();
                    $mysqli->commit();
                    $_SESSION['flash_success'] = 'Student record updated successfully.';
                    header('Location: view.php?id=' . $studentId);
                    exit;
                } catch (mysqli_sql_exception $exception) {
                    $mysqli->rollback();
                    error_log('UniTrack student edit error: ' . $exception->getMessage());
                    $errors[] = 'Student record could not be updated.';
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

$pageTitle = 'Edit Student';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Student record</p><h1>Edit student information</h1></div>
            <a class="button button-secondary" href="view.php?id=<?php echo (int) $studentId; ?>">Cancel</a>
        </div>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
        <?php endif; ?>
        <section class="panel">
            <form method="post" action="edit.php?id=<?php echo (int) $studentId; ?>" class="form-grid">
                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                <div class="form-group"><label for="registration_number">Registration number</label><input id="registration_number" type="text" name="registration_number" required maxlength="50" value="<?php echo e($student['registration_number']); ?>"></div>
                <div class="form-group"><label for="email">Email</label><input id="email" type="email" name="email" required maxlength="150" value="<?php echo e($student['email']); ?>"></div>
                <div class="form-group"><label for="first_name">First name</label><input id="first_name" type="text" name="first_name" required maxlength="100" value="<?php echo e($student['first_name']); ?>"></div>
                <div class="form-group"><label for="last_name">Last name</label><input id="last_name" type="text" name="last_name" required maxlength="100" value="<?php echo e($student['last_name']); ?>"></div>
                <div class="form-group">
                    <label for="gender">Gender</label>
                    <select id="gender" name="gender" required>
                        <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                            <option value="<?php echo e($gender); ?>" <?php echo $student['gender'] === $gender ? 'selected' : ''; ?>><?php echo e($gender); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label for="date_of_birth">Date of birth</label><input id="date_of_birth" type="date" name="date_of_birth" value="<?php echo e($student['date_of_birth']); ?>"></div>
                <div class="form-group"><label for="phone">Phone</label><input id="phone" type="tel" name="phone" maxlength="30" value="<?php echo e($student['phone']); ?>"></div>
                <div class="form-group"><label for="county">County</label><input id="county" type="text" name="county" maxlength="100" value="<?php echo e($student['county']); ?>"></div>
                <div class="form-group form-group-full"><label for="address">Address</label><textarea id="address" name="address" maxlength="255" rows="3"><?php echo e($student['address']); ?></textarea></div>
                <div class="form-group form-group-full">
                    <label for="programme_id">Academic programme</label>
                    <select id="programme_id" name="programme_id">
                        <option value="">No programme assigned</option>
                        <?php foreach ($programmes as $programme): ?>
                            <option value="<?php echo (int) $programme['programme_id']; ?>" <?php echo (string) $student['programme_id'] === (string) $programme['programme_id'] ? 'selected' : ''; ?>><?php echo e($programme['programme_name'] . ' (' . $programme['programme_code'] . ')'); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-actions form-group-full">
                    <button type="submit" class="button button-primary"><?php echo icon('circle-check', 'icon-sm'); ?> Save changes</button>
                    <a class="button button-secondary" href="view.php?id=<?php echo (int) $studentId; ?>">Cancel</a>
                </div>
            </form>
        </section>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
