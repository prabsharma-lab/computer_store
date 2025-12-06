<?php
// admin/admin_auth.php
// Protect all admin pages: only logged-in admin can access.

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) || 
    empty($_SESSION['is_admin']) || 
    $_SESSION['is_admin'] != 1
) {
    // Not logged in as admin → send to normal login
    header("Location: ../login.php");
    exit;
}
