<?php include 'includes/header.php'; ?>

<div class="hero">
    <div class="container">
        <h2>Welcome to Campus Management System</h2>
        <p>A comprehensive solution for managing student information, courses, and administrative tasks.</p>
        <?php if(!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true): ?>
            <a href="login.php" class="btn">Login to System</a>
        <?php else: ?>
            <a href="<?php echo $_SESSION['role'] === 'admin' ? 'admin/dashboard.php' : 'student/profile.php'; ?>" class="btn">Go to Dashboard</a>
        <?php endif; ?>
    </div>
</div>

<div class="container">
    <div class="card">
        <div class="card-header">
            <h3>Our Features</h3>
        </div>
        <div class="features">
            <div class="feature">
                <i class="fas fa-user-graduate fa-3x"></i>
                <h4>Student Registration</h4>
                <p>Easy and quick student registration with all necessary details.</p>
            </div>
            <div class="feature">
                <i class="fas fa-search fa-3x"></i>
                <h4>Search Students</h4>
                <p>Find any student quickly using our advanced search functionality.</p>
            </div>
            <div class="feature">
                <i class="fas fa-edit fa-3x"></i>
                <h4>Update Information</h4>
                <p>Keep student records up-to-date with easy editing options.</p>
            </div>
            <div class="feature">
                <i class="fas fa-user-shield fa-3x"></i>
                <h4>Secure System</h4>
                <p>All data is securely stored with proper authentication.</p>
            </div>
        </div>
    </div>
</div>

<style>
.features {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 1.5rem;
    margin-top: 1.5rem;
}

@media (max-width: 992px) {
    .features {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 600px) {
    .features {
        grid-template-columns: 1fr;
    }
}

.feature {
    text-align: center;
    padding: 1.5rem;
    border-radius: 8px;
    background-color: #f8f9fa;
    transition: transform 0.3s;
}

.feature:hover {
    transform: translateY(-5px);
}

.feature i {
    color: var(--primary-color);
    margin-bottom: 1rem;
}

.feature h4 {
    margin-bottom: 0.5rem;
    color: var(--secondary-color);
}
</style>

<?php include 'includes/footer.php'; ?>