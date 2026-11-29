<?php
declare(strict_types=1);

function studentLmsRootPrefix(): string
{
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    if (preg_match('#/(admin|student)/[^/]+$#', $script)) {
        return '../';
    }
    return '';
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function isStudentLoggedIn(): bool
{
    return !empty($_SESSION['loggedin']) && $_SESSION['loggedin'] === true && !empty($_SESSION['id']);
}

function isStudentAdmin(): bool
{
    return isStudentLoggedIn() && ($_SESSION['role'] ?? '') === 'admin';
}

function requireStudentLogin(): void
{
    if (!isStudentLoggedIn()) {
        header('Location: ' . studentLmsRootPrefix() . 'login.php');
        exit;
    }
}

function requireStudentAdmin(): void
{
    requireStudentLogin();
    if (!isStudentAdmin()) {
        header('Location: ' . studentLmsRootPrefix() . 'student/profile.php');
        exit;
    }
}

function generateCsrfToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verifyCsrfToken(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || !is_string($token) || $token === '') {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function logStudentActivity(mysqli $conn, string $actorNic, string $action, string $details): void
{
    $stmt = @mysqli_prepare($conn, 'INSERT INTO activity_logs (actor_nic, action, details) VALUES (?, ?, ?)');
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'sss', $actorNic, $action, $details);
        @mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }
}
