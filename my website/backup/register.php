<?php
/**
 * User Registration Page
 * 
 * Handles new user registration with validation, email uniqueness check,
 * and secure password hashing.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

// Redirect if already logged in
if (isLoggedIn()) {
    redirect('index.php');
}

$errors = [];
$name = $email = '';

// Process registration form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate CSRF token
    if (!validateCSRFToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    // Sanitize inputs
    $name = sanitize($_POST['name'] ?? '');
    $email = sanitize($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validate name
    if (empty($name)) {
        $errors[] = 'Full name is required.';
    }
    elseif (strlen($name) < 2 || strlen($name) > 100) {
        $errors[] = 'Name must be between 2 and 100 characters.';
    }

    // Validate email
    if (empty($email)) {
        $errors[] = 'Email address is required.';
    }
    elseif (!isValidEmail($email)) {
        $errors[] = 'Please enter a valid email address.';
    }
    else {
        // Check email uniqueness
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        if ($stmt->get_result()->num_rows > 0) {
            $errors[] = 'This email address is already registered.';
        }
        $stmt->close();
    }

    // Validate password
    if (empty($password)) {
        $errors[] = 'Password is required.';
    }
    elseif (!isValidPassword($password)) {
        $errors[] = 'Password must be at least 6 characters long.';
    }

    // Confirm password match
    if ($password !== $confirm) {
        $errors[] = 'Passwords do not match.';
    }

    // If no errors, create the user
    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, 'user')");
        $stmt->bind_param('sss', $name, $email, $hashedPassword);

        if ($stmt->execute()) {
            // Auto-login after registration
            loginUser($stmt->insert_id, $name, $email, 'user');
            setFlashMessage('Welcome to EventHub! Your account has been created.', 'success');
            redirect('index.php');
        }
        else {
            $errors[] = 'Registration failed. Please try again.';
        }
        $stmt->close();
    }
}

echo getHeader('Create Account');
?>

<section class="auth-section">
    <div class="auth-card">
        <div class="auth-header">
            <h1>Create Account</h1>
            <p>Join EventHub and start booking amazing events</p>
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

        <form method="POST" action="register.php" class="auth-form" id="registerForm" novalidate>
            <?php echo csrfField(); ?>
            
            <div class="form-group">
                <label for="name">Full Name</label>
                <input type="text" id="name" name="name" class="form-control" 
                       placeholder="Enter your full name"
                       value="<?php echo sanitize($name); ?>" required minlength="2" maxlength="100">
                <span class="form-error" id="nameError"></span>
            </div>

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
                       placeholder="Create a password (min 6 characters)" required minlength="6">
                <span class="form-error" id="passwordError"></span>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="form-control" 
                       placeholder="Confirm your password" required>
                <span class="form-error" id="confirmError"></span>
            </div>

            <button type="submit" class="btn btn-primary btn-block">Create Account</button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Sign in here</a></p>
        </div>
    </div>
</section>

<?php echo getFooter(); ?>
