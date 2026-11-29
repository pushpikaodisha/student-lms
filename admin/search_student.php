<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

$pageTitle = 'Search Students';
$nic = trim((string)($_GET['nic'] ?? ''));
$results = [];

if ($nic !== '') {
    $like = '%' . $nic . '%';
    $stmt = mysqli_prepare($conn, "SELECT id, nic, name, address, telephone, course FROM students WHERE role = 'student' AND (nic LIKE ? OR name LIKE ?) ORDER BY name ASC");
    mysqli_stmt_bind_param($stmt, 'ss', $like, $like);
    mysqli_stmt_execute($stmt);
    $res = mysqli_stmt_get_result($stmt);
    $results = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];
    mysqli_stmt_close($stmt);
}

include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3>Search Students</h3>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>
        <div class="card-body">
            <form method="GET" action="search_student.php">
                <div class="form-group">
                    <label for="nic">NIC Number or Student Name</label>
                    <input type="text" id="nic" name="nic" class="form-control" value="<?php echo e($nic); ?>" required>
                </div>
                <button type="submit" class="btn">Search</button>
            </form>
        </div>
    </div>

    <?php if ($nic !== ''): ?>
    <div class="card">
        <div class="card-header">
            <h4>Search Results (<?php echo count($results); ?>)</h4>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>NIC</th>
                        <th>Name</th>
                        <th>Telephone</th>
                        <th>Course</th>
                        <th>Address</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($results)): ?>
                        <tr><td colspan="6">No matching students found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($results as $row): ?>
                        <tr>
                            <td><?php echo e($row['nic']); ?></td>
                            <td><?php echo e($row['name']); ?></td>
                            <td><?php echo e($row['telephone']); ?></td>
                            <td><?php echo e($row['course']); ?></td>
                            <td><?php echo e($row['address']); ?></td>
                            <td><a href="update_student.php?id=<?php echo (int)$row['id']; ?>" class="btn">Edit</a></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php include '../includes/footer.php'; ?>
