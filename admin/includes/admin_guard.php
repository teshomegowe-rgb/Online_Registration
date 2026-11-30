<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow logged-in administrators
if (!isset($_SESSION["admin_id"]) || !isset($_SESSION["admin_name"])) {
    header("Location: ../admin/login.php");
    exit;
}