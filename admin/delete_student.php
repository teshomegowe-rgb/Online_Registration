
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: view_students.php");
    exit;
}

$student_id = (int)($_POST["student_id"] ?? 0);

if ($student_id <= 0) {
    $_SESSION["student_message"] = "Invalid student.";
    header("Location: view_students.php");
    exit;
}

try {
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$student_id]);

    if ($stmt->rowCount() > 0) {
        $_SESSION["student_message"] = "Student deleted successfully.";
    } else {
        $_SESSION["student_message"] = "Student not found.";
    }

} catch (PDOException $e) {
    error_log($e->getMessage());
    $_SESSION["student_message"] =
        "Unable to delete student because related records may exist.";
}

header("Location: view_students.php");
exit;
?>
