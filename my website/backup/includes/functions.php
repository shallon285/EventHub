<?php
/**
 * Utility Functions
 * 
 * General-purpose helpers: sanitization, redirects, flash messages, formatting.
 */

/**
 * Sanitize user input to prevent XSS
 */
function sanitize(string $data): string
{
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a given URL
 */
function redirect(string $url): void
{
    header("Location: $url");
    exit;
}

/**
 * Set a flash message to display on the next page load
 */
function setFlashMessage(string $message, string $type = 'info'): void
{
    $_SESSION['flash'] = [
        'message' => $message,
        'type' => $type // info, success, warning, error
    ];
}

/**
 * Get and clear the flash message
 */
function getFlashMessage(): ?array
{
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Display the flash message as HTML (if any)
 */
function displayFlashMessage(): string
{
    $flash = getFlashMessage();
    if ($flash) {
        $type = sanitize($flash['type']);
        $message = sanitize($flash['message']);
        return "<div class=\"alert alert-{$type}\" role=\"alert\">
                    <span>{$message}</span>
                    <button class=\"alert-close\" onclick=\"this.parentElement.remove()\">&times;</button>
                </div>";
    }
    return '';
}

/**
 * Format a date string for display
 */
function formatDate(string $date, string $format = 'M d, Y'): string
{
    return date($format, strtotime($date));
}

/**
 * Format a date and time string for display
 */
function formatDateTime(string $date, string $format = 'M d, Y \a\t h:i A'): string
{
    return date($format, strtotime($date));
}

/**
 * Format a price value
 */
function formatPrice(float $price): string
{
    return '$' . number_format($price, 2);
}

/**
 * Generate a unique booking reference
 * Format: BK-YYYYMMDD-XXXX (X = random alphanumeric)
 */
function generateBookingRef(): string
{
    $date = date('Ymd');
    $random = strtoupper(substr(bin2hex(random_bytes(2)), 0, 4));
    return "BK-{$date}-{$random}";
}

/**
 * Validate an email address
 */
function isValidEmail(string $email): bool
{
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Check if a string meets minimum password requirements
 * At least 6 characters
 */
function isValidPassword(string $password): bool
{
    return strlen($password) >= 6;
}

/**
 * Get common page header HTML
 */
function getHeader(string $title = 'EventHub', string $extraHead = ''): string
{
    $siteName = SITE_NAME;
    $siteUrl = SITE_URL;
    $userName = isset($_SESSION['user_name']) ? sanitize($_SESSION['user_name']) : '';
    $isLoggedIn = isLoggedIn();
    $isAdminUser = isAdmin();
    $flashHtml = displayFlashMessage();

    $navLinks = '';
    if ($isLoggedIn) {
        $navLinks .= '<li><a href="' . $siteUrl . '/index.php">Events</a></li>';
        $navLinks .= '<li><a href="' . $siteUrl . '/dashboard.php">My Bookings</a></li>';
        if ($isAdminUser) {
            $navLinks .= '<li><a href="' . $siteUrl . '/admin/index.php" class="nav-admin">Admin Panel</a></li>';
        }
        $navLinks .= '<li class="nav-user-info"><span class="nav-greeting">Hi, ' . $userName . '</span></li>';
        $navLinks .= '<li><a href="' . $siteUrl . '/logout.php" class="btn btn-outline btn-sm">Logout</a></li>';
    }
    else {
        $navLinks .= '<li><a href="' . $siteUrl . '/index.php">Events</a></li>';
        $navLinks .= '<li><a href="' . $siteUrl . '/login.php" class="btn btn-outline btn-sm">Login</a></li>';
        $navLinks .= '<li><a href="' . $siteUrl . '/register.php" class="btn btn-primary btn-sm">Register</a></li>';
    }

    return '<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="EventHub - Discover and book amazing events near you">
    <title>' . sanitize($title) . ' | ' . $siteName . '</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="' . $siteUrl . '/assets/css/style.css">
    ' . $extraHead . '
</head>
<body>
    <nav class="navbar">
        <div class="container nav-container">
            <a href="' . $siteUrl . '/index.php" class="nav-logo">
                <span class="logo-icon">🎫</span> ' . $siteName . '
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span><span></span><span></span>
            </button>
            <ul class="nav-links" id="navLinks">
                ' . $navLinks . '
            </ul>
        </div>
    </nav>
    <main class="main-content">
        <div class="container">
            ' . $flashHtml;
}

/**
 * Get common page footer HTML
 */
function getFooter(): string
{
    $siteName = SITE_NAME;
    $siteUrl = SITE_URL;
    $year = date('Y');

    return '
        </div>
    </main>
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3><span class="logo-icon">🎫</span> ' . $siteName . '</h3>
                    <p>Discover and book unforgettable events. Your next great experience is just a click away.</p>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="' . $siteUrl . '/index.php">Browse Events</a></li>
                        <li><a href="' . $siteUrl . '/register.php">Create Account</a></li>
                        <li><a href="' . $siteUrl . '/login.php">Sign In</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li>📧 info@eventhub.com</li>
                        <li>📞 +250 788 123 456</li>
                        <li>📍 Kigali, Rwanda</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; ' . $year . ' ' . $siteName . '. All rights reserved.</p>
            </div>
        </div>
    </footer>
    <script src="' . $siteUrl . '/assets/js/main.js"></script>
</body>
</html>';
}
