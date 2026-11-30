<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_courses.php");
    exit;
}

$studentId = $_SESSION["student_id"];
$courseId = filter_input(INPUT_POST, "course_id", FILTER_VALIDATE_INT);

function dropMessage($message, $type = "info") {
    $_SESSION["drop_message"] = $message;
    $_SESSION["drop_message_type"] = $type;
    header("Location: my_courses.php");
    exit;
}

if (!$courseId || $courseId <= 0) {
    dropMessage("Invalid course selection.", "danger");
}

try {
    $stmt = $pdo->prepare("
        DELETE FROM enrollments
        WHERE student_id = ? AND course_id = ?
    ");

    $stmt->execute([$studentId, $courseId]);

    if ($stmt->rowCount() > 0) {
        dropMessage("You have successfully dropped the course.", "success");
    } else {
        dropMessage("You were not enrolled in this course.", "warning");
    }

} catch (PDOException $e) {
    error_log("Drop course error: " . $e->getMessage());
    dropMessage("Unable to drop the course. Please try again.", "danger");
}
?>
