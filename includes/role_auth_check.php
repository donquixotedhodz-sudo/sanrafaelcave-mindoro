<?php
/**
 * Role-based Authentication Check
 * This file provides functions to check user authentication and role permissions
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if user is logged in
 * @return bool
 */
function isLoggedIn() {
    return isset($_SESSION['user_logged_in']) && $_SESSION['user_logged_in'] === true;
}

/**
 * Get current user's role
 * @return string|null
 */
function getUserRole() {
    return isset($_SESSION['user_role']) ? $_SESSION['user_role'] : null;
}

/**
 * Check if user has specific role
 * @param string $required_role
 * @return bool
 */
function hasRole($required_role) {
    return getUserRole() === $required_role;
}

/**
 * Check if user has any of the specified roles
 * @param array $allowed_roles
 * @return bool
 */
function hasAnyRole($allowed_roles) {
    $user_role = getUserRole();
    return in_array($user_role, $allowed_roles);
}

/**
 * Require user to be logged in, redirect if not
 * @param string $redirect_url
 */
function requireLogin($redirect_url = '../index.php') {
    if (!isLoggedIn()) {
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Require user to have specific role, redirect if not
 * @param string $required_role
 * @param string $redirect_url
 */
function requireRole($required_role, $redirect_url = '../index.php') {
    requireLogin();
    
    if (!hasRole($required_role)) {
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Require user to have any of the specified roles
 * @param array $allowed_roles
 * @param string $redirect_url
 */
function requireAnyRole($allowed_roles, $redirect_url = '../index.php') {
    requireLogin();
    
    if (!hasAnyRole($allowed_roles)) {
        header('Location: ' . $redirect_url);
        exit;
    }
}

/**
 * Get user information
 * @return array|null
 */
function getUserInfo() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'] ?? null,
        'fullname' => $_SESSION['user_fullname'] ?? null,
        'email' => $_SESSION['user_email'] ?? null,
        'role' => $_SESSION['user_role'] ?? null
    ];
}

/**
 * Redirect user to appropriate dashboard based on their role
 */
function redirectToDashboard() {
    if (!isLoggedIn()) {
        header('Location: ../index.php');
        exit;
    }
    
    $role = getUserRole();
    
    switch ($role) {
        case 'admin':
            header('Location: ../admin/dashboard.php');
            break;
        case 'tour_guide':
            header('Location: ../tour_guide/dashboard.php');
            break;
        case 'customer':
        default:
            header('Location: ../index.php');
            break;
    }
    exit;
}

/**
 * Check if user can access admin features
 * @return bool
 */
function canAccessAdmin() {
    return hasRole('admin');
}

/**
 * Check if user can access tour guide features
 * @return bool
 */
function canAccessTourGuide() {
    return hasAnyRole(['admin', 'tour_guide']);
}

/**
 * Check if user can access customer features
 * @return bool
 */
function canAccessCustomer() {
    return hasAnyRole(['admin', 'customer', 'tour_guide']);
}
?>