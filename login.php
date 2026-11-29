<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (!empty($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    header('Location: ' . (($_SESSION['role'] ?? '') === 'admin' ? 'admin/dashboard.php' : 'student/profile.php'));
    exit;
}

$username = "";
$password = "";
$login_err = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $login_err = "Invalid security token. Please refresh and try again.";
    } else {
        if (empty(trim((string)($_POST["username"] ?? '')))) {
            $login_err = "Please enter NIC number.";
        } else {
            $username = trim((string)$_POST["username"]);
        }

        if (empty($_POST["password"])) {
            $login_err = $login_err ?: "Please enter your password.";
        } else {
            $password = (string)$_POST["password"];
        }

        if (empty($login_err)) {
            $sql = "SELECT id, nic, name, password, role FROM students WHERE nic = ? LIMIT 1";

            if ($stmt = mysqli_prepare($conn, $sql)) {
                mysqli_stmt_bind_param($stmt, "s", $param_username);
                $param_username = $username;

                if (mysqli_stmt_execute($stmt)) {
                    mysqli_stmt_store_result($stmt);

                    if (mysqli_stmt_num_rows($stmt) === 1) {
                        mysqli_stmt_bind_result($stmt, $id, $nic, $name, $hashed_password, $role);
                        if (mysqli_stmt_fetch($stmt)) {
                            if (password_verify($password, $hashed_password)) {
                                session_regenerate_id(true);
                                $_SESSION["loggedin"] = true;
                                $_SESSION["id"] = (int)$id;
                                $_SESSION["nic"] = $nic;
                                $_SESSION["name"] = $name;
                                $_SESSION["role"] = $role;

                                mysqli_stmt_close($stmt);
                                header("Location: " . ($role === 'admin' ? 'admin/dashboard.php' : 'student/profile.php'));
                                exit;
                            } else {
                                $login_err = "Invalid NIC number or password.";
                            }
                        }
                    } else {
                        $login_err = "Invalid NIC number or password.";
                    }
                } else {
                    $login_err = "Something went wrong. Please try again later.";
                }

                mysqli_stmt_close($stmt);
            }
        }
    }
}
?>

<?php include 'includes/header.php'; ?>

<div class="container">
    <div class="card" style="max-width: 500px; margin: 2rem auto;">
        <div class="card-header">
            <h3>Login</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($login_err)): ?>
                <div class="alert alert-danger"><?php echo e($login_err); ?></div>
            <?php endif; ?>

            <form action="<?php echo e($_SERVER["PHP_SELF"]); ?>" method="post">
                <input type="hidden" name="csrf_token" value="<?php echo e(generateCsrfToken()); ?>">
                <div class="form-group">
                    <label for="username">NIC Number</label>
                    <input type="text" id="username" name="username" class="form-control" value="<?php echo e($username); ?>" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" required>
                </div>
                <div class="form-group">
                    <input type="submit" class="btn" value="Login">
                </div>
                <p>Don't have an account? <a href="student/register.php">Register now</a>.</p>
            </form>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>