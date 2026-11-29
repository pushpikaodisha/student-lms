<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: dashboard.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT id, nic, name, address, telephone, course FROM students WHERE id = ? AND role = 'student' LIMIT 1");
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
        $nic = trim((string)($_POST['nic'] ?? ''));
        $name = trim((string)($_POST['name'] ?? ''));
        $address = trim((string)($_POST['address'] ?? ''));
        $telephone = trim((string)($_POST['telephone'] ?? ''));
        $course = trim((string)($_POST['course'] ?? ''));

        if ($nic === '' || $name === '' || $address === '' || $telephone === '' || $course === '') {
            $error = 'All fields are required.';
        } else {
            $up = mysqli_prepare($conn, "UPDATE students SET nic = ?, name = ?, address = ?, telephone = ?, course = ? WHERE id = ? AND role = 'student'");
            mysqli_stmt_bind_param($up, 'sssssi', $nic, $name, $address, $telephone, $course, $id);
            if (mysqli_stmt_execute($up)) {
                mysqli_stmt_close($up);
                logStudentActivity($conn, (string)($_SESSION['nic'] ?? 'ADMIN'), 'STUDENT_UPDATE', 'Updated student NIC ' . $nic);
                $_SESSION['flash_success'] = 'Student updated successfully.';
                header('Location: dashboard.php');
                exit;
            }
            $error = 'Unable to update student (NIC may already exist).';
            mysqli_stmt_close($up);
        }

        $student = array_merge($student, compact('nic', 'name', 'address', 'telephone', 'course'));
    }
}

$pageTitle = 'Update Student';
include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card" style="max-width: 650px; margin: 0 auto;">
        <div class="card-header">
            <h3>Update Student</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                <div class="form-group">
                    <label for="nic">NIC Number</label>
                    <input type="text" id="nic" name="nic" class="form-control" value="<?php echo e($student['nic']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e($student['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" value="<?php echo e($student['telephone']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" class="form-control" value="<?php echo e($student['course']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="3" required><?php echo e($student['address']); ?></textarea>
                </div>
                <button type="submit" class="btn">Save Changes</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
