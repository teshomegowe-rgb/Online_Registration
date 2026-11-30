<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$studentId = $_SESSION["student_id"];

$message = $_SESSION["drop_message"] ?? "";
$messageType = $_SESSION["drop_message_type"] ?? "info";

unset($_SESSION["drop_message"]);
unset($_SESSION["drop_message_type"]);

$stmt = $pdo->prepare("
    SELECT 
        enrollments.id AS enrollment_id,
        courses.id AS course_id,
        courses.course_name,
        courses.course_code,
        courses.description,
        enrollments.enrollment_date
    FROM enrollments
    JOIN courses ON enrollments.course_id = courses.id
    WHERE enrollments.student_id = ?
    ORDER BY enrollments.enrollment_date DESC
");

$stmt->execute([$studentId]);
$myCourses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Courses | Student</title>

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
            <h2 class="fw-bold">My Courses</h2>
            <p class="text-muted mb-0">
                View and manage the courses you have enrolled in.
            </p>
        </div>

        <a href="available_courses.php" class="btn btn-primary">
            Browse Courses
        </a>
    </div>

    <?php if ($message !== ""): ?>
        <div class="alert alert-<?= htmlspecialchars($messageType) ?> alert-dismissible fade show">
            <?= htmlspecialchars($message) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Registered Courses</h5>

                <span class="badge bg-success fs-6">
                    Total: <?= count($myCourses) ?>
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">

                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Course Code</th>
                            <th>Course Name</th>
                            <th>Description</th>
                            <th>Enrollment Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (count($myCourses) > 0): ?>

                        <?php foreach ($myCourses as $index => $course): ?>
                            <tr>
                                <td><?= $index + 1 ?></td>

                                <td>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($course["course_code"]) ?>
                                    </span>
                                </td>

                                <td class="fw-semibold">
                                    <?= htmlspecialchars($course["course_name"]) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($course["description"] ?? "No description") ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($course["enrollment_date"]) ?>
                                </td>

                                <td>
                                    <form action="drop_course.php" method="POST"
                                          onsubmit="return confirm('Are you sure you want to drop this course?');">

                                        <input type="hidden" name="course_id"
                                               value="<?= (int)$course["course_id"] ?>">

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Drop Course
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <h5 class="text-muted">You haven't enrolled in any courses yet.</h5>

                                <a href="available_courses.php" class="btn btn-primary mt-2">
                                    Browse Available Courses
                                </a>
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>
            </div>

        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
