<?php
require_once __DIR__ . '/../includes/auth_check.php';
require_role('admin');
require_once __DIR__ . '/../config/database.php';

$errors = [];
$action = trim((string) ($_GET['action'] ?? ''));
$programmeId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
$programme = [
    'programme_name' => '',
    'programme_code' => '',
    'description' => '',
    'duration' => ''
];

if (in_array($action, ['edit', 'delete'], true) && $programmeId) {
    $statement = $mysqli->prepare(
        'SELECT programme_id, programme_name, programme_code, description, duration
         FROM programmes WHERE programme_id = ?'
    );
    $statement->bind_param('i', $programmeId);
    $statement->execute();
    $foundProgramme = $statement->get_result()->fetch_assoc();

    if ($foundProgramme) {
        $programme = $foundProgramme;
    } else {
        $_SESSION['flash_success'] = 'Programme not found.';
        header('Location: index.php');
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf_token($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Your session expired. Please refresh the page and try again.';
    } elseif (($action === 'delete') && $programmeId) {
        $deleteStatement = $mysqli->prepare('DELETE FROM programmes WHERE programme_id = ?');
        $deleteStatement->bind_param('i', $programmeId);
        $deleteStatement->execute();
        $_SESSION['flash_success'] = 'Programme deleted successfully.';
        header('Location: index.php');
        exit;
    } else {
        $name = trim((string) ($_POST['programme_name'] ?? ''));
        $code = strtoupper(trim((string) ($_POST['programme_code'] ?? '')));
        $description = trim((string) ($_POST['description'] ?? ''));
        $duration = trim((string) ($_POST['duration'] ?? ''));

        if ($name === '' || $code === '' || $duration === '') {
            $errors[] = 'Programme name, code and duration are required.';
        } elseif (strlen($name) > 150 || strlen($code) > 30 || strlen($duration) > 50) {
            $errors[] = 'One or more programme fields exceed the allowed length.';
        } else {
            $check = $mysqli->prepare(
                'SELECT programme_id FROM programmes WHERE programme_code = ? AND programme_id <> ?'
            );
            $checkProgrammeId = $programmeId ?: 0;
            $check->bind_param('si', $code, $checkProgrammeId);
            $check->execute();
            $check->store_result();

            if ($check->num_rows > 0) {
                $errors[] = 'That programme code is already in use.';
            } else {
                if ($action === 'edit' && $programmeId) {
                    $statement = $mysqli->prepare(
                        'UPDATE programmes
                         SET programme_name = ?, programme_code = ?, description = ?, duration = ?
                         WHERE programme_id = ?'
                    );
                    $statement->bind_param('ssssi', $name, $code, $description, $duration, $programmeId);
                    $statement->execute();
                    $_SESSION['flash_success'] = 'Programme updated successfully.';
                } else {
                    $statement = $mysqli->prepare(
                        'INSERT INTO programmes (programme_name, programme_code, description, duration)
                         VALUES (?, ?, ?, ?)'
                    );
                    $statement->bind_param('ssss', $name, $code, $description, $duration);
                    $statement->execute();
                    $_SESSION['flash_success'] = 'Programme added successfully.';
                }
                header('Location: index.php');
                exit;
            }
        }

        $programme = [
            'programme_name' => $name,
            'programme_code' => $code,
            'description' => $description,
            'duration' => $duration
        ];
    }
}

$programmes = $mysqli->query(
    'SELECT programme_id, programme_name, programme_code, description, duration
     FROM programmes ORDER BY programme_name'
)->fetch_all(MYSQLI_ASSOC);

$pageTitle = 'Manage Programmes';
require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/navbar.php';
?>
<main class="dashboard-layout">
    <?php require_once __DIR__ . '/../includes/sidebar.php'; ?>
    <section class="dashboard-content">
        <?php require_once __DIR__ . '/../includes/headers/admin-header.php'; ?>
        <div class="page-header">
            <div><p class="eyebrow">Academic administration</p><h1>Academic programmes</h1></div>
            <?php if ($action !== 'add' && $action !== 'edit' && $action !== 'delete'): ?>
                <a class="button button-primary" href="index.php?action=add"><?php echo icon('plus', 'icon-sm'); ?> Add programme</a>
            <?php endif; ?>
        </div>

        <?php if (!empty($_SESSION['flash_success'])): ?>
            <div class="alert alert-success"><p><?php echo e($_SESSION['flash_success']); ?></p></div>
            <?php unset($_SESSION['flash_success']); ?>
        <?php endif; ?>
        <?php if ($errors): ?>
            <div class="alert alert-error"><?php foreach ($errors as $error): ?><p><?php echo e($error); ?></p><?php endforeach; ?></div>
        <?php endif; ?>

        <?php if ($action === 'add' || $action === 'edit'): ?>
            <section class="panel">
                <div class="panel-header">
                    <h2><?php echo $action === 'edit' ? 'Edit programme' : 'Add programme'; ?></h2>
                    <a href="index.php">Back to programmes</a>
                </div>
                <form method="post" action="index.php?action=<?php echo e($action); ?><?php echo $programmeId ? '&amp;id=' . (int) $programmeId : ''; ?>" class="form-grid">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <div class="form-group">
                        <label for="programme_name">Programme name</label>
                        <input id="programme_name" type="text" name="programme_name" maxlength="150" required value="<?php echo e($programme['programme_name']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="programme_code">Course code</label>
                        <input id="programme_code" type="text" name="programme_code" maxlength="30" required value="<?php echo e($programme['programme_code']); ?>">
                    </div>
                    <div class="form-group">
                        <label for="duration">Duration</label>
                        <input id="duration" type="text" name="duration" maxlength="50" required value="<?php echo e($programme['duration']); ?>">
                    </div>
                    <div class="form-group form-group-full">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" maxlength="3000" rows="4"><?php echo e($programme['description']); ?></textarea>
                    </div>
                    <div class="form-actions form-group-full">
                        <button type="submit" class="button button-primary"><?php echo icon('circle-check', 'icon-sm'); ?> Save programme</button>
                        <a class="button button-secondary" href="index.php">Cancel</a>
                    </div>
                </form>
            </section>
        <?php elseif ($action === 'delete' && $programmeId): ?>
            <section class="panel danger-panel">
                <h2>Delete programme</h2>
                <p>Are you sure you want to delete <strong><?php echo e($programme['programme_name']); ?></strong>? Students assigned to this programme will become unassigned.</p>
                <form method="post" action="index.php?action=delete&amp;id=<?php echo (int) $programmeId; ?>" class="form-actions delete-actions">
                    <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">
                    <button type="submit" class="button button-danger">Yes, delete programme</button>
                    <a class="button button-secondary" href="index.php">Cancel</a>
                </form>
            </section>
        <?php else: ?>
            <section class="panel">
                <div class="table-wrap">
                    <table>
                        <thead><tr><th scope="col">Course code</th><th scope="col">Programme</th><th scope="col">Duration</th><th scope="col">Actions</th></tr></thead>
                        <tbody>
                            <?php foreach ($programmes as $item): ?>
                                <tr>
                                    <td><strong><?php echo e($item['programme_code']); ?></strong></td>
                                    <td><?php echo e($item['programme_name']); ?></td>
                                    <td><?php echo e($item['duration']); ?></td>
                                    <td class="table-actions">
                                        <a class="action-link" href="view.php?id=<?php echo (int) $item['programme_id']; ?>" aria-label="View programme"><?php echo icon('eye', 'icon-sm'); ?> View</a>
                                        <a class="action-link" href="index.php?action=edit&amp;id=<?php echo (int) $item['programme_id']; ?>" aria-label="Edit programme"><?php echo icon('pencil', 'icon-sm'); ?> Edit</a>
                                        <a class="action-link action-link-danger" href="index.php?action=delete&amp;id=<?php echo (int) $item['programme_id']; ?>" aria-label="Delete programme"><?php echo icon('trash-2', 'icon-sm'); ?> Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (!$programmes): ?><tr><td colspan="4">No programmes found.</td></tr><?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        <?php endif; ?>
        <?php require_once __DIR__ . '/../includes/footer.php'; ?>
    </section>
</main>
