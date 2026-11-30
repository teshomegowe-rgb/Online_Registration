<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Only allow logged-in students
if (!isset($_SESSION["student_id"]) || !isset($_SESSION["student_name"])) {
    header("Location: ../student/login.php");
    exit;
}