<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, nic, name FROM students WHERE id = ? AND role = 'student' LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$student = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

if (!$student) {
    $_SESSION['flash_error'] = 'Student record not found.';
    header('Location: dashboard.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } else {
        $newPassword = (string)($_POST['new_password'] ?? '');
        if (strlen($newPassword) < 6) {
            $error = 'Temporary password must be at least 6 characters.';
        } else {
            $hash = password_hash($newPassword, PASSWORD_DEFAULT);
            $up = mysqli_prepare($conn, "UPDATE students SET password = ? WHERE id = ? AND role = 'student'");
            mysqli_stmt_bind_param($up, 'si', $hash, $id);
            mysqli_stmt_execute($up);
            mysqli_stmt_close($up);

            logStudentActivity($conn, (string)($_SESSION['nic'] ?? 'ADMIN'), 'PASSWORD_RESET', 'Reset password for student NIC ' . $student['nic']);
            $_SESSION['flash_success'] = 'Password reset successfully for ' . $student['name'] . '.';
            header('Location: dashboard.php');
            exit;
        }
    }
}

$pageTitle = 'Reset Student Password';
include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card" style="max-width: 500px; margin: 0 auto;">
        <div class="card-header">
            <h3>Reset Password</h3>
        </div>
        <div class="card-body">
            <p><strong>Student:</strong> <?php echo e($student['name']); ?> (<?php echo e($student['nic']); ?>)</p>
            <?php if ($error): ?><div class="alert alert-danger"><?php echo e($error); ?></div><?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                <div class="form-group">
                    <label for="new_password">New Temporary Password</label>
                    <input type="password" id="new_password" name="new_password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" class="btn">Reset Password</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
