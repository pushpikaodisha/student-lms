<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentLogin();

if (isStudentAdmin()) {
    header('Location: ../admin/dashboard.php');
    exit;
}

$stmt = mysqli_prepare($conn, "SELECT nic, name, address, telephone, course, created_at FROM students WHERE id = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 'i', $_SESSION['id']);
mysqli_stmt_execute($stmt);
$res = mysqli_stmt_get_result($stmt);
$student = $res ? mysqli_fetch_assoc($res) : null;
mysqli_stmt_close($stmt);

$pageTitle = 'My Profile';
include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card" style="max-width: 650px; margin: 0 auto;">
        <div class="card-header">
            <h3>My Profile</h3>
            <a href="change_password.php" class="btn">Change Password</a>
        </div>
        <div class="card-body">
            <?php if (!$student): ?>
                <p>Profile not found.</p>
            <?php else: ?>
                <p><strong>NIC Number:</strong> <?php echo e($student['nic']); ?></p>
                <p><strong>Name:</strong> <?php echo e($student['name']); ?></p>
                <p><strong>Course:</strong> <?php echo e($student['course']); ?></p>
                <p><strong>Telephone:</strong> <?php echo e($student['telephone']); ?></p>
                <p><strong>Address:</strong> <?php echo e($student['address']); ?></p>
            <?php endif; ?>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
