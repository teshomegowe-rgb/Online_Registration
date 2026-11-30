<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$studentId = $_SESSION["student_id"];
$message = $_SESSION["enrollment_message"] ?? "";
$messageType = $_SESSION["enrollment_message_type"] ?? "info";

unset($_SESSION["enrollment_message"]);
unset($_SESSION["enrollment_message_type"]);

$stmt = $pdo->prepare("
    SELECT * FROM courses
    WHERE id NOT IN (
        SELECT course_id FROM enrollments WHERE student_id = ?
    )
    ORDER BY course_name ASC
");
$stmt->execute([$studentId]);
$courses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Available Courses | Student</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Student Portal
        </a>

        <div>
            <a href="dashboard.php" class="btn btn-light btn-sm me-2">
                Dashboard
            </a>
            <a href="logout.php" class="btn btn-danger btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <h2 class="fw-bold">Available Courses</h2>
            <p class="text-muted mb-0">
                Browse and enroll in courses you haven't registered for.
            </p>
        </div>

        <a href="my_courses.php" class="btn btn-success">
            My Courses
        </a>
    </div>

    <?php if ($message !== ""): ?>
        <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">

        <?php if (count($courses) > 0): ?>

            <?php foreach ($courses as $course): ?>
                <div class="col-md-6 col-lg-4">

                    <div class="card border-0 shadow-sm h-100">

                        <div class="card-body d-flex flex-column">

                            <span class="badge bg-primary align-self-start mb-3">
                                <?= htmlspecialchars($course["course_code"]) ?>
                            </span>

                            <h5 class="card-title fw-bold">
                                <?= htmlspecialchars($course["course_name"]) ?>
                            </h5>

                            <p class="card-text text-muted">
                                <?= htmlspecialchars($course["description"] ?? "No description available.") ?>
                            </p>

                            <div class="mt-auto pt-3">

                                <form action="enroll.php" method="POST">
                                    <input type="hidden" name="course_id"
                                           value="<?= (int)$course["id"] ?>">

                                    <button type="submit" class="btn btn-primary w-100">
                                        Enroll in Course
                                    </button>
                                </form>

                            </div>

                        </div>
                    </div>

                </div>
            <?php endforeach; ?>

        <?php else: ?>

            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <h4 class="text-success fw-bold">
                            All Courses Completed for Registration
                        </h4>
                        <p class="text-muted mb-3">
                            You are already enrolled in all currently available courses.
                        </p>
                        <a href="my_courses.php" class="btn btn-success">
                            View My Courses
                        </a>
                    </div>
                </div>
            </div>

        <?php endif; ?>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
