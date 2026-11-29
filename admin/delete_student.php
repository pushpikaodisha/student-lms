<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !verifyCsrfToken($_POST['csrf_token'] ?? '')) {
    $_SESSION['flash_error'] = 'Invalid request.';
    header('Location: dashboard.php');
    exit;
}

$id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    $_SESSION['flash_error'] = 'Invalid student ID.';
    header('Location: dashboard.php');
    exit;
}

$stmt = mysqli_prepare($conn, "DELETE FROM students WHERE id = ? AND role = 'student'");
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    logStudentActivity($conn, (string)($_SESSION['nic'] ?? 'ADMIN'), 'STUDENT_DELETE', 'Deleted student ID #' . $id);
    $_SESSION['flash_success'] = 'Student deleted successfully.';
} else {
    $_SESSION['flash_error'] = 'Student record not found.';
}
mysqli_stmt_close($stmt);

header('Location: dashboard.php');
exit;
