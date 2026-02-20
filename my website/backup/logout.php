<?php
/**
 * Logout
 * 
 * Destroys the session and redirects to the homepage.
 */

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';

logoutUser();
// Start a new session for the flash message
session_start();
setFlashMessage('You have been successfully logged out.', 'info');
redirect('index.php');
