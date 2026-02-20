<?php
/**
 * Admin Login Page
 * 
 * Separate login page for admin access.
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Redirect if already logged in as admin
if (isAdmin()) {
    redirect('index.php');
}

// If logged in but not admin, redirect to homepage
if (isLoggedIn() && !isAdmin()) {
    setFlashMessage('You do not have admin access.', 'error');
    redirect('../index.php');
}

$errors = [];
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission.';
    }

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $errors[] = 'Email and password are required.';
    }

    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND role = 'admin'");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                loginUser($user['id'], $user['name'], $user['email'], $user['role']);
                setFlashMessage('Welcome back, Admin!', 'success');
                redirect('index.php');
            }
            else {
                $errors[] = 'Invalid credentials.';
            }
        }
        else {
            $errors[] = 'Invalid credentials or insufficient privileges.';
        }
        $stmt->close();
    }
}

echo getHeader('Admin Login');
?>

<section class="auth-section">
    <div class="auth-card admin-login">
        <div class="auth-header">
            <span class="admin-badge">🔒 Admin</span>
            <h1>Admin Login</h1>
            <p>Sign in to access the admin panel</p>
        </div>

        <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul class="error-list">
                <?php foreach ($errors as $error): ?>
                    <li><?php echo sanitize($error); ?></li>
                <?php
    endforeach; ?>
            </ul>
        </div>
        <?php
endif; ?>

        <form method="POST" action="login.php" class="auth-form" novalidate>
            <?php echo csrfField(); ?>
            
            <div class="form-group">
                <label for="email">Admin Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="admin@eventhub.com"
                       value="<?php echo sanitize($email); ?>" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" 
                       placeholder="Enter your password" required>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In as Admin</button>
        </form>

        <div class="auth-footer">
            <p><a href="../login.php">← Back to User Login</a></p>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
