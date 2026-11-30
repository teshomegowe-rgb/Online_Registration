<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: available_courses.php");
    exit;
}

$studentId = $_SESSION["student_id"];
$courseId = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);

function redirectWithMessage($message, $type = "info") {
    $_SESSION["enrollment_message"] = $message;
    $_SESSION["enrollment_message_type"] = $type;
    header("Location: available_courses.php");
    exit;
}

if (!$courseId || $courseId <= 0) {
    redirectWithMessage("Invalid course selection.", "danger");
}

try {
    // Check whether the course exists
    $stmt = $pdo->prepare("SELECT id FROM courses WHERE id = ?");
    $stmt->execute([$courseId]);

    if (!$stmt->fetch()) {
        redirectWithMessage("The selected course does not exist.", "danger");
    }

    // Check for existing enrollment
    $stmt = $pdo->prepare("
        SELECT id FROM enrollments
        WHERE student_id = ? AND course_id = ?
    ");
    $stmt->execute([$studentId, $courseId]);

    if ($stmt->fetch()) {
        redirectWithMessage("You are already enrolled in this course.", "warning");
    }

    // Enroll student
    $stmt = $pdo->prepare("
        INSERT INTO enrollments (student_id, course_id, enrollment_date)
        VALUES (?, ?, NOW())
    ");

    $stmt->execute([$studentId, $courseId]);

    redirectWithMessage("Successfully enrolled in the course!", "success");

} catch (PDOException $e) {
    error_log("Enrollment error: " . $e->getMessage());
    redirectWithMessage("Enrollment failed. Please try again.", "danger");
}
?>
