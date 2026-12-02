<?php
/**
 * Authentication Guard
 * Protects admin routes and redirects unauthenticated users to login.php
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_user_id']) && empty($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}
