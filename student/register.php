<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

if (isStudentLoggedIn()) {
    header('Location: ' . (isStudentAdmin() ? '../admin/dashboard.php' : 'profile.php'));
    exit;
}

$error = '';
$form = ['nic' => '', 'name' => '', 'address' => '', 'telephone' => '', 'course' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($form as $k => $_) {
        $form[$k] = trim((string)($_POST[$k] ?? ''));
    }
    $password = (string)($_POST['password'] ?? '');
    $confirmPassword = (string)($_POST['confirm_password'] ?? '');

    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid security token.';
    } elseif (in_array('', $form, true) || $password === '') {
        $error = 'All fields are required.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO students (nic, name, address, telephone, course, password, role) VALUES (?, ?, ?, ?, ?, ?, 'student')");
        mysqli_stmt_bind_param($stmt, 'ssssss', $form['nic'], $form['name'], $form['address'], $form['telephone'], $form['course'], $hash);
        if (mysqli_stmt_execute($stmt)) {
            $newId = mysqli_insert_id($conn);
            mysqli_stmt_close($stmt);
            session_regenerate_id(true);
            $_SESSION['loggedin'] = true;
            $_SESSION['id'] = (int)$newId;
            $_SESSION['nic'] = $form['nic'];
            $_SESSION['name'] = $form['name'];
            $_SESSION['role'] = 'student';
            header('Location: profile.php');
            exit;
        }
        $error = 'Registration failed (NIC may already be registered).';
        mysqli_stmt_close($stmt);
    }
}

$pageTitle = 'Register';
include '../includes/header.php';
?>
<div class="container" style="margin-top: 2rem;">
    <div class="card" style="max-width: 600px; margin: 0 auto;">
        <div class="card-header">
            <h3>Student Registration</h3>
        </div>
        <div class="card-body">
            <?php if ($error): ?>
                <div class="alert alert-danger"><?php echo e($error); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                <div class="form-group">
                    <label for="nic">NIC Number</label>
                    <input type="text" id="nic" name="nic" class="form-control" value="<?php echo e($form['nic']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control" value="<?php echo e($form['name']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="telephone">Telephone</label>
                    <input type="text" id="telephone" name="telephone" class="form-control" value="<?php echo e($form['telephone']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="course">Course</label>
                    <input type="text" id="course" name="course" class="form-control" value="<?php echo e($form['course']); ?>" required>
                </div>
                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" class="form-control" rows="2" required><?php echo e($form['address']); ?></textarea>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" minlength="6" required>
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm Password</label>
                    <input type="password" id="confirm_password" name="confirm_password" class="form-control" minlength="6" required>
                </div>
                <button type="submit" class="btn">Register</button>
            </form>
        </div>
    </div>
</div>
<?php include '../includes/footer.php'; ?>
