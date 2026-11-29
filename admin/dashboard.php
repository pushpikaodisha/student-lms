<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

$pageTitle = 'Admin Dashboard';

$totalRes = mysqli_query($conn, "SELECT COUNT(*) AS cnt FROM students WHERE role = 'student'");
$totalStudents = (int)(mysqli_fetch_assoc($totalRes)['cnt'] ?? 0);

$coursesRes = mysqli_query($conn, "SELECT COUNT(DISTINCT course) AS cnt FROM students WHERE role = 'student'");
$totalCourses = (int)(mysqli_fetch_assoc($coursesRes)['cnt'] ?? 0);

$studentsRes = mysqli_query($conn, "SELECT id, nic, name, telephone, course, created_at FROM students WHERE role = 'student' ORDER BY created_at DESC LIMIT 25");
$students = $studentsRes ? mysqli_fetch_all($studentsRes, MYSQLI_ASSOC) : [];

$flashSuccess = $_SESSION['flash_success'] ?? '';
$flashError = $_SESSION['flash_error'] ?? '';
unset($_SESSION['flash_success'], $_SESSION['flash_error']);

include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3>Admin Dashboard</h3>
            <div style="display:flex; gap:0.5rem; flex-wrap:wrap;">
                <a href="activity_log.php" class="btn btn-secondary">Activity Log</a>
                <a href="export_students.php" class="btn">Export CSV</a>
                <a href="search_student.php" class="btn">Search Students</a>
            </div>
        </div>
        <div class="card-body">
            <?php if ($flashSuccess): ?>
                <div class="alert alert-success"><?php echo e($flashSuccess); ?></div>
            <?php endif; ?>
            <?php if ($flashError): ?>
                <div class="alert alert-danger"><?php echo e($flashError); ?></div>
            <?php endif; ?>
            <p><strong>Total Registered Students:</strong> <?php echo $totalStudents; ?> | <strong>Courses:</strong> <?php echo $totalCourses; ?></p>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Registered Students</h3>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIC</th>
                        <th>Name</th>
                        <th>Telephone</th>
                        <th>Course</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($students)): ?>
                        <tr><td colspan="5">No students registered yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($students as $row): ?>
                        <tr>
                            <td><?php echo e($row['nic']); ?></td>
                            <td><?php echo e($row['name']); ?></td>
                            <td><?php echo e($row['telephone']); ?></td>
                            <td><?php echo e($row['course']); ?></td>
                            <td>
                                <a href="update_student.php?id=<?php echo (int)$row['id']; ?>" class="btn">Edit</a>
                                <a href="reset_password.php?id=<?php echo (int)$row['id']; ?>" class="btn btn-secondary">Reset PW</a>
                                <form method="POST" action="delete_student.php" style="display:inline;" onsubmit="return confirm('Delete this student?');">
                                    <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                                    <input type="hidden" name="id" value="<?php echo (int)$row['id']; ?>">
                                    <button type="submit" class="btn btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
