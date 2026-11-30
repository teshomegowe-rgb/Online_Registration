
<?php
session_start();
require_once "../database.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit;
}

$student_count = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$course_count = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
$enrollment_count = $pdo->query("SELECT COUNT(*) FROM enrollments")->fetchColumn();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <style>
        body {
            background: #f4f6f9;
        }

        .dashboard-card {
            border: none;
            border-radius: 15px;
            transition: transform 0.2s;
        }

        .dashboard-card:hover {
            transform: translateY(-4px);
        }

        .main-container {
            margin-top: 40px;
        }

        .stat-number {
            font-size: 2rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="dashboard.php">Course Registration Admin</a>

        <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
    </div>
</nav>

<div class="container main-container">

    <h1 class="mb-2">
        Welcome, <?= htmlspecialchars($_SESSION["admin_name"] ?? "Admin") ?>
    </h1>

    <p class="text-muted mb-4">Admin Dashboard</p>

    <!-- Statistics -->
    <div class="row g-4 mb-5">

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-muted">Total Students</h5>
                    <div class="stat-number text-primary">
                        <?= $student_count ?>
                    </div>
                    <a href="view_students.php" class="btn btn-primary mt-3">
                        View Students
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-muted">Total Courses</h5>
                    <div class="stat-number text-success">
                        <?= $course_count ?>
                    </div>
                    <a href="manage_courses.php" class="btn btn-success mt-3">
                        Manage Courses
                    </a>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card dashboard-card shadow-sm">
                <div class="card-body p-4">
                    <h5 class="text-muted">Total Enrollments</h5>
                    <div class="stat-number text-warning">
                        <?= $enrollment_count ?>
                    </div>
                    <a href="view_enrollments.php" class="btn btn-warning mt-3">
                        View Enrollments
                    </a>
                </div>
            </div>
        </div>

    </div>

    <!-- Admin Navigation -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-4">

            <h4 class="mb-4">Management</h4>

            <div class="row g-3">

                <div class="col-md-6">
                    <a href="manage_courses.php"
                       class="btn btn-outline-primary w-100 p-3">
                        Manage Courses
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="view_students.php"
                       class="btn btn-outline-success w-100 p-3">
                        View Registered Students
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="view_enrollments.php"
                       class="btn btn-outline-warning w-100 p-3">
                        View Student Enrollments
                    </a>
                </div>

                <div class="col-md-6">
                    <a href="logout.php"
                       class="btn btn-outline-danger w-100 p-3">
                        Logout
                    </a>
                </div>

            </div>

        </div>
    </div>

</div>

</body>
</html>
