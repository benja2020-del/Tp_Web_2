<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function getUserRole() {
    return $_SESSION['role'] ?? null;
}

function getCurrentUserId() {
    return $_SESSION['user_id'] ?? null;
}

function redirectIfNotLoggedIn() {
    if (!isLoggedIn()) {
        header("Location: login.php");
        exit();
    }
}

function redirectIfNotRole($role) {
    redirectIfNotLoggedIn();
    if ($_SESSION['role'] !== $role) {
        header("Location: dashboard.php");
        exit();
    }
}

function redirectIfNotAdmin() {
    redirectIfNotRole('admin');
}
?>