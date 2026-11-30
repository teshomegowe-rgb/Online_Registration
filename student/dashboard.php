
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["student_id"])) {
    header("Location: login.php");
    exit;
}

$studentName = $_SESSION["student_name"] ?? "Student";

$stmt = $pdo->prepare("SELECT COUNT(*) FROM enrollments WHERE student_id = ?");
$stmt->execute([$_SESSION["student_id"]]);
$enrolledCount = $stmt->fetchColumn();

$stmt = $pdo->query("SELECT COUNT(*) FROM courses");
$totalCourses = $stmt->fetchColumn();

$stmt = $pdo->prepare("
    SELECT COUNT(*) 
    FROM courses 
    WHERE id NOT IN (
        SELECT course_id FROM enrollments WHERE student_id = ?
    )
");
$stmt->execute([$_SESSION["student_id"]]);
$availableCount = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Dashboard | Course Registration</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="dashboard.php">
            Student Portal
        </a>

        <div>
            <span class="text-white me-3 d-none d-sm-inline">
                <?= htmlspecialchars($studentName) ?>
            </span>

            <a href="logout.php" class="btn btn-light btn-sm">
                Logout
            </a>
        </div>
    </div>
</nav>

<div class="container py-5">

    <div class="mb-4">
        <h2 class="fw-bold">
            Welcome, <?= htmlspecialchars($studentName) ?>!
        </h2>
        <p class="text-muted">
            Manage your course registration from your dashboard.
        </p>
    </div>

    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Total Courses</h6>
                    <h2 class="fw-bold text-primary">
                        <?= $totalCourses ?>
                    </h2>
                    <p class="mb-0">Courses offered by the system</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">My Enrollments</h6>
                    <h2 class="fw-bold text-success">
                        <?= $enrolledCount ?>
                    </h2>
                    <p class="mb-0">Courses you have registered for</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <h6 class="text-muted">Available Courses</h6>
                    <h2 class="fw-bold text-warning">
                        <?= $availableCount ?>
                    </h2>
                    <p class="mb-0">Courses available for enrollment</p>
                </div>
            </div>
        </div>

    </div>

    <h4 class="fw-bold mb-3">Quick Actions</h4>

    <div class="row g-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">Browse Courses</h5>
                    <p class="text-muted">
                        Explore available courses and register for the ones you want.
                    </p>
                    <a href="available_courses.php" class="btn btn-primary">
                        View Available Courses
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <h5 class="fw-bold">My Courses</h5>
                    <p class="text-muted">
                        View your registered courses and manage your enrollments.
                    </p>
                    <a href="my_courses.php" class="btn btn-success">
                        View My Courses
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
