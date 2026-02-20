<?php
/**
 * Authentication & Authorization Helpers
 * 
 * Handles session checks, role-based access, CSRF tokens, and login/logout.
 */

/**
 * Check if a user is currently logged in
 */
function isLoggedIn(): bool
{
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Check if the current user has admin role
 */
function isAdmin(): bool
{
    return isLoggedIn() && isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

/**
 * Require the user to be logged in; redirect to login page if not
 */
function requireLogin(): void
{
    if (!isLoggedIn()) {
        setFlashMessage('Please log in to continue.', 'warning');
        redirect('login.php');
    }
}

/**
 * Require the user to be an admin; redirect if not
 */
function requireAdmin(): void
{
    if (!isAdmin()) {
        setFlashMessage('Access denied. Admin privileges required.', 'error');
        redirect('index.php');
    }
}

/**
 * Log in a user by setting session variables
 */
function loginUser(int $id, string $name, string $email, string $role): void
{
    // Regenerate session ID to prevent session fixation attacks
    session_regenerate_id(true);

    $_SESSION['user_id'] = $id;
    $_SESSION['user_name'] = $name;
    $_SESSION['user_email'] = $email;
    $_SESSION['user_role'] = $role;
}

/**
 * Log out the current user
 */
function logoutUser(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }

    session_destroy();
}

/**
 * Generate a CSRF token and store it in the session
 */
function generateCSRFToken(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Validate a submitted CSRF token against the session token
 */
function validateCSRFToken(string $token): bool
{
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Output a hidden CSRF input field for forms
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . generateCSRFToken() . '">';
}
