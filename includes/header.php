<?php
if (!isset($conn) && file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} elseif (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/functions.php';
$prefix = studentLmsRootPrefix();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($pageTitle) ? e($pageTitle) . ' | Student LMS' : 'Student LMS'; ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="<?php echo e($prefix); ?>assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-row">
        <a class="brand" href="<?php echo e($prefix); ?>index.php">
            <i class="fas fa-university"></i> Student LMS
        </a>
        <nav class="nav-links">
            <?php if (isStudentLoggedIn()): ?>
                <?php if (isStudentAdmin()): ?>
                    <a href="<?php echo e($prefix); ?>admin/dashboard.php">Dashboard</a>
                    <a href="<?php echo e($prefix); ?>admin/activity_log.php">Activity Log</a>
                    <a href="<?php echo e($prefix); ?>admin/search_student.php">Search</a>
                <?php else: ?>
                    <a href="<?php echo e($prefix); ?>student/profile.php">Profile</a>
                <?php endif; ?>
                <a href="<?php echo e($prefix); ?>student/change_password.php">Password</a>
                <a href="<?php echo e($prefix); ?>logout.php">Logout</a>
            <?php else: ?>
                <a href="<?php echo e($prefix); ?>login.php">Login</a>
                <a href="<?php echo e($prefix); ?>student/register.php">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">
