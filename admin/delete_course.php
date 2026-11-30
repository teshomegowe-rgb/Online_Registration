<?php
session_start();
require_once "../database.php";

// Check whether admin is logged in
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

// Allow deletion only through a POST request
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: manage_courses.php");
    exit;
}

$course_id = (int)($_POST["course_id"] ?? 0);

if ($course_id <= 0) {
    $_SESSION["course_message"] = "Invalid course.";
    header("Location: manage_courses.php");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM courses WHERE id = ?");
    $stmt->execute([$course_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION["course_message"] = "Course deleted successfully.";
    } else {
        $_SESSION["course_message"] = "Course not found.";
    }
} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION["course_message"] =
        "Unable to delete this course. It may have related enrollments.";
}

header("Location: manage_courses.php");
exit;
?>
