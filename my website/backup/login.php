<?php
/**
 * User Login Page
 * 
 * Authenticates users with email/password and creates a session.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$email = '';

// Process login form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    // Validate inputs
    if (empty($email)) {
        $errors[] = 'Email address is required.';
    }
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }

    // Authenticate user
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id, name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password'])) {
                loginUser($user['id'], $user['name'], $user['email'], $user['role']);

                // Redirect based on role
                if ($user['role'] === 'admin') {
                    setFlashMessage('Welcome back, ' . $user['name'] . '!', 'success');
                    redirect('admin/index.php');
                }
                else {
                    setFlashMessage('Welcome back, ' . $user['name'] . '!', 'success');
                    redirect('index.php');
                }
            }
            else {
                $errors[] = 'Invalid email or password.';
            }
        }
        else {
            $errors[] = 'Invalid email or password.';
        }
        $stmt->close();
    }
}

echo getHeader('Sign In');
?>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your EventHub account</p>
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

        <form method="POST" action="login.php" class="auth-form" id="loginForm" novalidate>
            <?php echo csrfField(); ?>
            
            <div class="form-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="Enter your email"
                       value="<?php echo sanitize($email); ?>" required>
                <span class="form-error" id="emailError"></span>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" class="form-control" 
                       placeholder="Enter your password" required>
                <span class="form-error" id="passwordError"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Sign In</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Register here</a></p>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
