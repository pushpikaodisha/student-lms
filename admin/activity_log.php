<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';
requireStudentAdmin();

$res = mysqli_query($conn, 'SELECT actor_nic, action, details, created_at FROM activity_logs ORDER BY created_at DESC LIMIT 50');
$logs = $res ? mysqli_fetch_all($res, MYSQLI_ASSOC) : [];

$pageTitle = 'Activity Log';
include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card">
        <div class="card-header">
            <h3>Admin Activity Log</h3>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>Admin</th>
                        <th>Action</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($logs)): ?>
                        <tr><td colspan="4">No activity recorded yet.</td></tr>
                    <?php else: ?>
                        <?php foreach ($logs as $log): ?>
                        <tr>
                            <td><?php echo e($log['created_at']); ?></td>
                            <td><?php echo e($log['actor_nic']); ?></td>
                            <td><?php echo e($log['action']); ?></td>
                            <td><?php echo e($log['details']); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
