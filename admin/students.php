<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$search = trim((string) ($_GET['search'] ?? ''));
$errors = [];

$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code FROM programmes ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_GET['action'] ?? '') === 'add') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } else {
        $email = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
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
        if (strlen($password) < 8) {
            $errors[] = 'Password must be at least 8 characters.';
        }
        if ($registrationNumber === '' || $firstName === '' || $lastName === '') {
            $errors[] = 'Registration number, first name and last name are required.';
        }
        if (!in_array($gender, ['Male', 'Female', 'Other'], true)) {
            $errors[] = 'Select a valid gender.';
        }
        if (!$errors) {
            $emailCheck = $mysqli->prepare('SELECT user_id FROM users WHERE email = ?');
            $emailCheck->bind_param('s', $email);
            $emailCheck->execute();
            $emailCheck->store_result();
            $registrationCheck = $mysqli->prepare('SELECT student_id FROM students WHERE registration_number = ?');
            $registrationCheck->bind_param('s', $registrationNumber);
            $registrationCheck->execute();
            $registrationCheck->store_result();

            if ($emailCheck->num_rows > 0) {
                $errors[] = 'That email address is already registered.';
            } elseif ($registrationCheck->num_rows > 0) {
                $errors[] = 'That registration number is already registered.';
            } else {
                $mysqli->begin_transaction();
                try {
                    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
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
                        $registrationNumber,
                        $firstName,
                        $lastName,
                        $gender,
                        $dateOfBirth,
                        $phone,
                        $county,
                        $address,
                        $programmeId
                    );
                    $studentStatement->execute();
                    $mysqli->commit();
                    $_SESSION['flash_success'] = 'Student registered successfully.';
                    header('Location: students.php');
                    exit;
                } catch (mysqli_sql_exception $exception) {
                    $mysqli->rollback();
                    error_log('UniTrack admin student registration error: ' . $exception->getMessage());
                    $errors[] = 'Student could not be registered.';
                }
            }
        }
    }
}

if ($search !== '') {
    $likeSearch = '%' . $search . '%';
    $statement = $mysqli->prepare(
        'SELECT s.student_id, s.registration_number, s.first_name, s.last_name,
                s.gender, u.email, p.programme_name
         FROM students s
         INNER JOIN users u ON u.user_id = s.user_id
         LEFT JOIN programmes p ON p.programme_id = s.programme_id
         WHERE s.first_name LIKE ? OR s.last_name LIKE ?
            OR s.registration_number LIKE ? OR u.email LIKE ?
         ORDER BY s.last_name, s.first_name'
    );
    $statement->bind_param('ssss', $likeSearch, $likeSearch, $likeSearch, $likeSearch);
    $statement->execute();
    $students = $statement->get_result()->fetch_all(MYSQLI_ASSOC);
} else {
    $students = $mysqli->query(
        'SELECT s.student_id, s.registration_number, s.first_name, s.last_name,
                s.gender, u.email, p.programme_name
         FROM students s
         INNER JOIN users u ON u.user_id = s.user_id
         LEFT JOIN programmes p ON p.programme_id = s.programme_id
         ORDER BY s.last_name, s.first_name'
    )->fetch_all(MYSQLI_ASSOC);
}

$pageTitle = 'Student Records';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Administration</p><h1>Student records</h1></div>
            <?php if (($_GET['action'] ?? '') !== 'add'): ?>
                <a class="button button-primary" href="students.php?action=add"><?php echo icon('plus', 'icon-sm'); ?> Register student</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success"><p><?php echo e($_SESSION['flash_success']); ?></p></div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>

        <?php if (($_GET['action'] ?? '') === 'add'): ?>
            <?php if ($errors): ?>
                <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
            <?php endif; ?>
            <section class="panel">
                <div class="panel-header"><h2>Register student manually</h2><a href="students.php">Back to records</a></div>
                <form method="post" action="students.php?action=add" class="form-grid">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <?php
                    $fields = [
                        'registration_number' => 'Registration number',
                        'email' => 'Email',
                        'first_name' => 'First name',
                        'last_name' => 'Last name',
                        'phone' => 'Phone',
                        'county' => 'County',
                        'date_of_birth' => 'Date of birth'
                    ];
                    foreach ($fields as $name => $label):
                        $type = $name === 'email' ? 'email' : ($name === 'date_of_birth' ? 'date' : 'text');
                    ?>
                        <div class="form-group">
                            <label for="<?php echo e($name); ?>"><?php echo e($label); ?></label>
                            <input id="<?php echo e($name); ?>" type="<?php echo e($type); ?>" name="<?php echo e($name); ?>" maxlength="150" <?php echo in_array($name, ['registration_number', 'email', 'first_name', 'last_name'], true) ? 'required' : ''; ?> value="<?php echo e($_POST[$name] ?? ''); ?>">
                        </div>
                    <?php endforeach; ?>
                    <div class="form-group">
                        <label for="gender">Gender</label>
                        <select id="gender" name="gender" required>
                            <option value="">Select gender</option>
                            <?php foreach (['Male', 'Female', 'Other'] as $gender): ?>
                                <option value="<?php echo e($gender); ?>" <?php echo ($_POST['gender'] ?? '') === $gender ? 'selected' : ''; ?>><?php echo e($gender); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input id="password" type="password" name="password" minlength="8" maxlength="255" required>
                    </div>
                    <div class="form-group form-group-full">
                        <label for="address">Address</label>
                        <textarea id="address" name="address" maxlength="255" rows="3"><?php echo e($_POST['address'] ?? ''); ?></textarea>
                    </div>
                    <div class="form-group form-group-full">
                        <label for="programme_id">Academic programme</label>
                        <select id="programme_id" name="programme_id">
                            <option value="">No programme assigned</option>
                            <?php foreach ($programmes as $programme): ?>
                                <option value="<?php echo (int) $programme['programme_id']; ?>" <?php echo (string) ($_POST['programme_id'] ?? '') === (string) $programme['programme_id'] ? 'selected' : ''; ?>><?php echo e($programme['programme_name'] . ' (' . $programme['programme_code'] . ')'); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="form-actions form-group-full">
                        <button type="submit" class="button button-primary"><?php echo icon('plus', 'icon-sm'); ?> Register student</button>
                        <a class="button button-secondary" href="students.php">Cancel</a>
                    </div>
                </form>
            </section>
        <?php else: ?>
            <section class="panel">
                <form method="get" action="students.php" class="search-form">
                    <div class="form-group">
                        <label for="search">Search by name, registration number or email</label>
                        <input id="search" type="search" name="search" value="<?php echo e($search); ?>" placeholder="Enter search term">
                    </div>
                    <button type="submit" class="button button-primary"><?php echo icon('search', 'icon-sm'); ?> Search</button>
                    <?php if ($search !== ''): ?><a class="button button-secondary" href="students.php">Clear</a><?php endif; ?>
                </form>
            </section>

            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead><tr><th scope="col">Registration</th><th scope="col">Name</th><th scope="col">Email</th><th scope="col">Gender</th><th scope="col">Programme</th><th scope="col">Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td><?php echo e($student['registration_number']); ?></td>
                                    <td><?php echo e($student['first_name'] . ' ' . $student['last_name']); ?></td>
                                    <td><?php echo e($student['email']); ?></td>
                                    <td><?php echo e($student['gender']); ?></td>
                                    <td><?php echo e($student['programme_name'] ?: 'Not assigned'); ?></td>
                                    <td class="student-actions">
                                        <a class="action-link" href="../records/view.php?id=<?php echo (int) $student['student_id']; ?>" aria-label="View <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>"><?php echo icon('eye', 'icon-sm'); ?> View</a>
                                        <a class="action-link" href="../records/edit.php?id=<?php echo (int) $student['student_id']; ?>" aria-label="Edit <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>"><?php echo icon('pencil', 'icon-sm'); ?> Edit</a>
                                        <a class="action-link action-link-danger" href="../records/delete.php?id=<?php echo (int) $student['student_id']; ?>" aria-label="Delete <?php echo e($student['first_name'] . ' ' . $student['last_name']); ?>"><?php echo icon('trash-2', 'icon-sm'); ?> Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$students): ?>
                                <tr>
                                    <td colspan="6">
                                        <div class="empty-state">
                                            <h3>No student records found</h3>
                                            <p>Try another search or add a student record.</p>
                                        </div>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
