
<?php

// Signout
require_once __DIR__ . '/../../config/config.php';

// Record logout activity before destroying the session
if (isset($_SESSION['user_id'])) {
    logActivity(
        $pdo,
        $_SESSION['user_id'],
        $_SESSION['user_email'],
        'logout',
        'success'
    );
}

// End the user's session
endUserSession($pdo);

// Clear session data
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to the Paw-nderland homepage
header('Location: ' . BASE_URL . '/index.php');
exit;

?>
